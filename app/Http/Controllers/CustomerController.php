<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\Mobil;
use App\Models\Penyewaan;
use App\Models\Sopir;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Data dummy rute perjalanan.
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
     * Data dummy paket perjalanan.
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

    /** Ubah model mobil menjadi format yang dipakai komponen katalog lama. */
    private function presentCars($query)
    {
        return $query->get()->map(function (Mobil $mobil) {
            return (object) [
                'id' => $mobil->id,
                'name' => $mobil->nama_mobil,
                'brand' => $mobil->merek,
                'category' => optional($mobil->kategori)->nama_kategori ?? 'Lainnya',
                'price' => (float) $mobil->harga_per_hari,
                'seats' => $mobil->kapasitas_penumpang,
                'transmission' => $mobil->transmisi,
                'fuel' => $mobil->bahan_bakar,
                'status' => $mobil->status,
                'image' => $mobil->foto_utama ? asset('storage/' . $mobil->foto_utama) : asset('images/cars/car-placeholder.svg'),
                'desc' => $mobil->deskripsi,
            ];
        });
    }

    /** Halaman beranda pelanggan menggunakan armada database. */
    public function home()
    {
        $popularQuery = Mobil::with('kategori')->where('status', 'Tersedia')
            ->where('is_popular', true)->latest();
        $popularCars = $this->presentCars((clone $popularQuery)->take(3));
        if ($popularCars->isEmpty()) {
            $popularCars = $this->presentCars(Mobil::with('kategori')->where('status', 'Tersedia')->latest()->take(3));
        }
        $packages = $this->samplePackages();
        $drivers = Sopir::where('status', 'Tersedia')->orderBy('nama_sopir')->get();
        $routes = $this->sampleRoutes();
        $categoryNames = \App\Models\KategoriMobil::orderBy('nama_kategori')->pluck('nama_kategori');
        $totalCars = Mobil::count();

        return view('customer.home', compact('popularCars', 'packages', 'drivers', 'routes', 'categoryNames', 'totalCars'));
    }

    /** Katalog customer selalu membaca data mobil dari database. */
    public function catalog(Request $request)
    {
        $query = Mobil::with('kategori')->where('status', '!=', 'Perawatan')->latest();
        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->whereHas('kategori', fn ($q) => $q->where('nama_kategori', $request->category));
        }
        if ($request->filled('q')) {
            $like = '%' . $request->q . '%';
            $query->where(fn ($q) => $q->where('nama_mobil', 'like', $like)
                ->orWhere('merek', 'like', $like));
        }
        $cars = $this->presentCars($query);
        $routes = $this->sampleRoutes();
        $categories = \App\Models\KategoriMobil::orderBy('nama_kategori')->pluck('nama_kategori')->prepend('Semua');
        $selectedRoute = $routes->first();

        return view('customer.catalog', compact('cars', 'routes', 'categories', 'selectedRoute'));
    }

    /**
     * Halaman paket perjalanan.
     */
    public function packages()
    {
        $packages = $this->samplePackages();

        return view('customer.packages', compact('packages'));
    }

   /**
     * Halaman daftar supir.
     */
    public function drivers()
    {
        $drivers = Sopir::orderBy('nama_sopir')->get()->map(function (Sopir $sopir) {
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
                'photo' => $sopir->foto ? asset('storage/' . $sopir->foto) : asset('images/cars/driver-placeholder.svg'),
            ];
        });

        return view('customer.drivers', compact('drivers'));
    }

    /**
     * Halaman form booking.
     */
    public function createBooking()
{
    $cars = $this->presentCars(Mobil::with('kategori')->where('status', 'Tersedia')->orderBy('nama_mobil'));

    $drivers = Sopir::where('status', 'Tersedia')->orderBy('nama_sopir')->get();

    return view('customer.booking', compact('cars', 'drivers'));
}

    /**
     * Simpan booking sementara (siap dihubungkan ke database Penyewaan & Pembayaran).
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
            $mobil = Mobil::whereKey($validated["car_id"])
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
                    throw new \RuntimeException('Pilih sopir yang tersedia untuk layanan Dengan Sopir.');
                }
                $sopir = Sopir::whereKey($validated['driver'])->where('status', 'Tersedia')->lockForUpdate()->first();
                if (! $sopir) {
                    throw new \RuntimeException('Sopir yang dipilih sudah tidak tersedia.');
                }
                $jadwalSopirBentrok = Penyewaan::where('sopir_id', $sopir->id)
                    ->whereNotIn('status_booking', ['Ditolak', 'Dibatalkan', 'Selesai'])
                    ->whereDate('tanggal_mulai', '<=', $validated['end_date'])
                    ->whereDate('tanggal_selesai', '>=', $validated['start_date'])
                    ->exists();
                if ($jadwalSopirBentrok) {
                    throw new \RuntimeException('Sopir sudah memiliki jadwal pada tanggal tersebut.');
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
            ->withErrors(['booking' => 'Terjadi kesalahan saat menyimpan booking.']);
    }
}

    /**
     * Dashboard riwayat penyewaan pelanggan.
     */
    public function dashboard()
    {
        $bookings = Penyewaan::with('mobil')
            ->where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(function ($booking) {
                return (object) [
                    'id' => $booking->kode_booking,
                    'car_name' => $booking->mobil
                        ? $booking->mobil->merek . ' ' . $booking->mobil->nama_mobil
                        : 'Mobil tidak tersedia',
                    'start_date' => $booking->tanggal_mulai->format('d M Y'),
                    'end_date' => $booking->tanggal_selesai->format('d M Y'),
                    'pickup_location' => $booking->lokasi_pengambilan,
                    'status' => $booking->status_booking,
                ];
            });

        return view('customer.dashboard', compact('bookings'));
    }
    /**
     * Halaman informasi & kontak.
     */
    public function info()
    {
        return view('customer.info');
    }

    /**
     * Simpan pesan kontak sementara.
     */
    public function storeContact(Request $request)
    {
        $request->validate([
            'nama' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:150',
            'pesan' => 'nullable|string',
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim.');
    }
}