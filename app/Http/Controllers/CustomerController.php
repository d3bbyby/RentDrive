<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Mobil;
use App\Models\Penyewaan;
use App\Models\Sopir;
use App\Models\Kontak;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Data rute perjalanan.
     */
    private function sampleRoutes()
    {
        return collect([
            (object) ['id' => 'r1', 'name' => 'Malang Kota (Fullday)', 'distance' => 'Dalam Kota', 'duration' => '12 Jam', 'multiplier' => 1.0, 'extra' => 0],
            (object) ['id' => 'r2', 'name' => 'Batu / Wisata Agro', 'distance' => '± 25 km', 'duration' => '12 Jam', 'multiplier' => 1.0, 'extra' => 75000],
            (object) ['id' => 'r3', 'name' => 'Bandara Juanda (Surabaya)', 'distance' => '± 95 km', 'duration' => 'Sekali Jalan', 'multiplier' => 1.0, 'extra' => 250000],
            (object) ['id' => 'r4', 'name' => 'Bromo / Tumpak Sewu', 'distance' => '± 65 km', 'duration' => 'Fullday', 'multiplier' => 1.0, 'extra' => 300000],
        ]);
    }

    /**
     * Data paket perjalanan.
     */
    private function samplePackages()
    {
        return collect([
            (object) [
                'id' => 'p1',
                'name' => 'Paket City Drive',
                'badge' => 'Hemat',
                'duration' => '12 Jam',
                'price' => 450000,
                'highlight' => false,
                'features' => ['Unit City Car / MPV standar', 'Area Malang & Batu', 'Bebas biaya pemesanan'],
            ],
            (object) [
                'id' => 'p2',
                'name' => 'Paket Wisata Keluarga',
                'badge' => 'Terpopuler',
                'duration' => '24 Jam',
                'price' => 950000,
                'highlight' => true,
                'features' => ['Unit MPV / SUV 7 Kursi', 'Termasuk Supir berpengalaman', 'Antar-jemput hotel/stasiun', 'Rute fleksibel wisata'],
            ],
            (object) [
                'id' => 'p3',
                'name' => 'Paket Bandara Juanda',
                'badge' => 'Praktis',
                'duration' => '1x Jalan',
                'price' => 600000,
                'highlight' => false,
                'features' => ['Unit nyaman & ber-AC', 'Termasuk Supir & Tol', 'Tepat waktu sesuai jadwal flight'],
            ],
        ]);
    }

    /**
     * Format data mobil untuk halaman customer.
     */
    private function presentCars($query)
    {
        return $query->with(['kategori', 'activeRental'])
            ->get()
            ->map(function (Mobil $mobil) {

                $rental = $mobil->activeRental->first();

                $isRented = $rental !== null || $mobil->status === 'Disewa';

                return (object) [
                    'id' => $mobil->id,
                    'name' => $mobil->nama_mobil,
                    'brand' => $mobil->merek,
                    'category' => optional($mobil->kategori)->nama_kategori ?? 'Lainnya',
                    'price' => (float) $mobil->harga_per_hari,
                    'seats' => $mobil->kapasitas_penumpang,
                    'transmission' => $mobil->transmisi,
                    'fuel' => $mobil->bahan_bakar,
                    'status' => $isRented ? 'Sedang Disewa' : $mobil->status,
                    'rental_start' => $rental?->tanggal_mulai?->format('d M Y'),
                    'rental_end' => $rental?->tanggal_selesai?->format('d M Y'),
                    'rental_days' => $rental?->durasi_hari,
                    'rental_location' => $rental?->lokasi_pengambilan,
                    'image' => $mobil->foto_utama
                        ? asset('storage/' . $mobil->foto_utama)
                        : asset('images/cars/car-placeholder.svg'),
                    'desc' => $mobil->deskripsi,
                ];
            });
    }

    /**
     * Halaman beranda customer.
     */
    public function home()
    {
        $popularQuery = Mobil::with('kategori')
            ->where('status', 'Tersedia')
            ->where('is_popular', true)
            ->latest();

        $popularCars = $this->presentCars((clone $popularQuery)->take(3));

        if ($popularCars->isEmpty()) {
            $popularCars = $this->presentCars(
                Mobil::with('kategori')
                    ->where('status', 'Tersedia')
                    ->latest()
                    ->take(3)
            );
        }

        $packages = $this->samplePackages();

        $drivers = Sopir::where('status', 'Tersedia')
            ->orderBy('nama_sopir')
            ->get();

        $routes = $this->sampleRoutes();

        $categoryNames = \App\Models\KategoriMobil::orderBy('nama_kategori')
            ->pluck('nama_kategori');

        $totalCars = Mobil::count();

        return view('customer.home', compact(
            'popularCars',
            'packages',
            'drivers',
            'routes',
            'categoryNames',
            'totalCars'
        ));
    }

    /**
     * Katalog customer.
     */
    public function catalog(Request $request)
    {
        $query = Mobil::with('kategori')
            ->where('status', '!=', 'Perawatan')
            ->latest();

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('nama_kategori', $request->category);
            });
        }

        if ($request->filled('q')) {
            $like = '%' . $request->q . '%';

            $query->where(function ($q) use ($like) {
                $q->where('nama_mobil', 'like', $like)
                    ->orWhere('merek', 'like', $like);
            });
        }

        $cars = $this->presentCars($query);

        $routes = $this->sampleRoutes();

        $categories = \App\Models\KategoriMobil::orderBy('nama_kategori')
            ->pluck('nama_kategori')
            ->prepend('Semua');

        $selectedRoute = $routes->first();

        return view('customer.catalog', compact(
            'cars',
            'routes',
            'categories',
            'selectedRoute'
        ));
    }

    /**
     * Halaman paket.
     */
    public function packages()
    {
        $packages = $this->samplePackages();

        return view('customer.packages', compact('packages'));
    }

    /**
     * Halaman daftar sopir.
     */
    public function drivers()
    {
        $drivers = Sopir::orderBy('nama_sopir')
            ->get()
            ->map(function (Sopir $sopir) {

                return (object) [
                    'id' => $sopir->id,
                    'name' => $sopir->nama_sopir,
                    'nama_sopir' => $sopir->nama_sopir,
                    'phone' => $sopir->phone,
                    'no_sim' => $sopir->no_sim,
                    'tarif_per_hari' => $sopir->tarif_per_hari,
                    'alamat' => $sopir->alamat,
                    'status' => $sopir->status,
                    'foto' => $sopir->foto,
                    'photo' => $sopir->foto
                        ? asset('storage/' . $sopir->foto)
                        : asset('images/cars/driver-placeholder.svg'),
                ];
            });

        return view('customer.drivers', compact('drivers'));
    }

    /**
     * Form booking.
     */
    public function createBooking()
    {
        $cars = $this->presentCars(
            Mobil::where('status', 'Tersedia')
                ->whereDoesntHave('activeRental')
                ->orderBy('nama_mobil')
        );

        $drivers = Sopir::where('status', 'Tersedia')
            ->orderBy('nama_sopir')
            ->get();

        return view('customer.booking', compact('cars', 'drivers'));
    }

    /**
     * Simpan booking.
     */
    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'car_id' => ['required', 'exists:mobil,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'pickup_location' => ['required', 'string', 'max:200'],
            'service_type' => ['required', 'in:Lepas Kunci,Dengan Sopir'],
            'pickup_time' => ['nullable', 'date_format:H:i'],
            'driver' => ['nullable', 'exists:sopir,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $mobil = Mobil::whereKey($validated['car_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($mobil->status !== 'Tersedia') {
                    throw new \RuntimeException('Mobil tidak tersedia.');
                }

                $bentrok = Penyewaan::where('mobil_id', $mobil->id)
                    ->whereNotIn('status_booking', [
                        'Ditolak',
                        'Dibatalkan',
                        'Selesai',
                    ])
                    ->whereDate('tanggal_mulai', '<=', $validated['end_date'])
                    ->whereDate('tanggal_selesai', '>=', $validated['start_date'])
                    ->exists();

                if ($bentrok) {
                    throw new \RuntimeException(
                        'Mobil sudah dipesan pada tanggal tersebut.'
                    );
                }

                $durasi = max(
                    1,
                    (int) Carbon::parse($validated['start_date'])
                        ->diffInDays(Carbon::parse($validated['end_date']))
                );

                $biayaMobil = $durasi * (float) $mobil->harga_per_hari;

                $sopir = null;
                $biayaSopir = 0;

                if ($validated['service_type'] === 'Dengan Sopir') {

                    if (empty($validated['driver'])) {
                        throw new \RuntimeException(
                            'Pilih sopir yang tersedia untuk layanan Dengan Sopir.'
                        );
                    }

                    $sopir = Sopir::whereKey($validated['driver'])
                        ->where('status', 'Tersedia')
                        ->lockForUpdate()
                        ->first();

                    if (!$sopir) {
                        throw new \RuntimeException(
                            'Sopir yang dipilih sudah tidak tersedia.'
                        );
                    }

                    $jadwalSopirBentrok = Penyewaan::where('sopir_id', $sopir->id)
                        ->whereNotIn('status_booking', [
                            'Ditolak',
                            'Dibatalkan',
                            'Selesai'
                        ])
                        ->whereDate('tanggal_mulai', '<=', $validated['end_date'])
                        ->whereDate('tanggal_selesai', '>=', $validated['start_date'])
                        ->exists();

                    if ($jadwalSopirBentrok) {
                        throw new \RuntimeException(
                            'Sopir sudah memiliki jadwal pada tanggal tersebut.'
                        );
                    }

                    $biayaSopir = $durasi * (float) $sopir->tarif_per_hari;
                }

                Penyewaan::create([
                    'kode_booking' => 'RD-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                    'user_id' => auth()->id(),
                    'mobil_id' => $mobil->id,
                    'sopir_id' => $sopir?->id,
                    'tanggal_mulai' => $validated['start_date'],
                    'tanggal_selesai' => $validated['end_date'],
                    'durasi_hari' => $durasi,
                    'lokasi_pengambilan' => $validated['pickup_location'],
                    'jam_pengambilan' => $validated['pickup_time'] ?? '08:00',
                    'layanan' => $validated['service_type'],
                    'biaya_mobil' => $biayaMobil,
                    'biaya_sopir' => $biayaSopir,
                    'total_biaya' => $biayaMobil + $biayaSopir,
                    'catatan' => $validated['notes'] ?? null,
                    'status_booking' => 'Menunggu Konfirmasi',
                ]);
            });

            return redirect()
                ->route('dashboard')
                ->with('success', 'Booking berhasil dikirim! Menunggu konfirmasi admin.');

        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->withErrors(['car_id' => $e->getMessage()]);

        } catch (\Throwable $e) {

            Log::error('Booking gagal disimpan: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors([
                    'booking' => 'Terjadi kesalahan saat menyimpan booking.'
                ]);
        }
    }

    /**
     * Dashboard dan riwayat penyewaan customer.
     */
    public function dashboard()
    {
        $userId = auth()->id();

        // Semua booking milik customer yang sedang login.
        $customerBookings = Penyewaan::where('user_id', $userId);

        // Total seluruh booking customer.
        $totalBookings = (clone $customerBookings)->count();

        // Total nilai booking, tidak termasuk booking ditolak/dibatalkan.
        $totalSpent = (float) (clone $customerBookings)
            ->whereNotIn('status_booking', ['Ditolak', 'Dibatalkan'])
            ->sum('total_biaya');

        // Riwayat booking beserta data mobil dan pembayaran.
        $bookings = Penyewaan::with([
                'mobil',
                'pembayaran'
            ])
            ->where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($booking) {

                $pembayaranTerkini = $booking->pembayaran
                    ->sortByDesc('created_at')
                    ->first();

                $paidTotal = (float) $booking->pembayaran
                    ->whereIn('status_pembayaran', [
                        'DP Terverifikasi',
                        'Lunas'
                    ])
                    ->sum('jumlah_bayar');

                return (object) [
                    'id' => $booking->kode_booking,

                    'car_name' => $booking->mobil
                        ? trim(
                            $booking->mobil->merek . ' ' .
                            $booking->mobil->nama_mobil
                        )
                        : 'Mobil tidak tersedia',

                    'start_date' => $booking->tanggal_mulai?->format('d M Y') ?? '-',
                    'end_date' => $booking->tanggal_selesai?->format('d M Y') ?? '-',
                    'pickup_location' => $booking->lokasi_pengambilan,
                    'status' => $booking->status_booking,
                    'duration' => $booking->durasi_hari,
                    'total' => (float) $booking->total_biaya,
                    'booking_id' => $booking->id,
                    'payments' => $booking->pembayaran,

                    'payment_status' => $pembayaranTerkini
                        ? $pembayaranTerkini->status_pembayaran
                        : 'Belum Dibayar',

                    'paid_total' => $paidTotal,
                ];
            });

        // Informasi rekening dari pengaturan admin.
        $bankInfo = Pengaturan::where('key', 'bank_info')
            ->value('value');

        return view('customer.dashboard', compact(
            'bookings',
            'bankInfo',
            'totalBookings',
            'totalSpent'
        ));
    }

    /**
     * Halaman informasi dan kontak.
     */
    public function info()
    {
        return view('customer.info');
    }

    /**
     * Simpan pesan customer ke database dan siapkan WhatsApp.
     */
    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'subjek' => 'required|string|max:150',
            'pesan' => 'required|string|max:3000',
        ]);

        Kontak::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'subjek' => $data['subjek'],
            'pesan' => $data['pesan'],
            'is_read' => false,
        ]);

        $waText = "Halo RentDrive, saya {$data['nama']}.\n"
            . "Topik: {$data['subjek']}\n"
            . "Email: {$data['email']}\n"
            . "Pesan: {$data['pesan']}";

        $waUrl = 'https://wa.me/6281234567890?text=' . urlencode($waText);

        return back()
            ->with('success', 'Pesan berhasil dikirim ke admin RentDrive.')
            ->with('whatsapp_url', $waUrl);
    }

    /**
     * Simpan bukti pembayaran customer.
     */
    public function storePayment(Request $request, Penyewaan $penyewaan)
    {
        // Pastikan booking milik customer yang sedang login.
        abort_unless($penyewaan->user_id === auth()->id(), 403);

        if (in_array($penyewaan->status_booking, [
            'Ditolak',
            'Dibatalkan',
            'Selesai'
        ])) {
            return back()->withErrors([
                'pembayaran' => 'Booking ini sudah tidak menerima pembayaran.'
            ]);
        }

        // Cegah upload berulang saat pembayaran masih diverifikasi.
        if ($penyewaan->pembayaran()
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->exists()) {

            return back()->withErrors([
                'pembayaran' => 'Pembayaran sebelumnya masih menunggu verifikasi admin.'
            ]);
        }

        $data = $request->validate([
            'jenis_pembayaran' => 'required|in:DP,Bayar Penuh,Pelunasan',
            'metode_pembayaran' => 'required|in:Transfer Bank,QRIS',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        // Hitung pembayaran yang sudah diverifikasi.
        $sudahDibayar = (float) $penyewaan->pembayaran()
            ->whereIn('status_pembayaran', [
                'DP Terverifikasi',
                'Lunas'
            ])
            ->sum('jumlah_bayar');

        $sisa = max(
            0,
            (float) $penyewaan->total_biaya - $sudahDibayar
        );

        if ($sisa <= 0) {
            return back()->withErrors([
                'pembayaran' => 'Booking ini sudah lunas.'
            ]);
        }

        // Tentukan nominal pembayaran.
        if ($data['jenis_pembayaran'] === 'DP') {

            $jumlah = min(
                $sisa,
                round((float) $penyewaan->total_biaya * 0.30)
            );

            $jenis = 'DP';

        } else {

            $jumlah = $sisa;

            $jenis = $data['jenis_pembayaran'] === 'Pelunasan'
                ? 'Pelunasan'
                : 'Bayar Penuh';
        }

        // Simpan bukti transfer.
        $path = $request->file('bukti_transfer')
            ->store('pembayaran', 'public');

        Pembayaran::create([
            'penyewaan_id' => $penyewaan->id,
            'kode_pembayaran' => 'PAY-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
            'jenis_pembayaran' => $jenis,
            'metode_pembayaran' => $data['metode_pembayaran'],
            'jumlah_bayar' => $jumlah,
            'bukti_transfer' => $path,
            'status_pembayaran' => 'Menunggu Verifikasi',
            'tanggal_bayar' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.'
            );
    }
}
