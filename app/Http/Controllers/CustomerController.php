<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Data dummy armada untuk kebutuhan pengembangan UI & alur pelanggan.
     */
    private function sampleCars()
    {
        return collect([
            (object) [
                'id' => 'c1',
                'name' => 'Brio RS',
                'brand' => 'Honda',
                'category' => 'City Car',
                'price' => 320000,
                'seats' => 5,
                'transmission' => 'Manual',
                'status' => 'Tersedia',
                'image' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=900&q=80',
                'desc' => 'Lincah, irit BBM, cocok untuk mobilitas dalam kota.',
            ],
            (object) [
                'id' => 'c2',
                'name' => 'Innova Zenix Hybrid',
                'brand' => 'Toyota',
                'category' => 'MPV',
                'price' => 650000,
                'seats' => 7,
                'transmission' => 'Otomatis',
                'status' => 'Tersedia',
                'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=900&q=80',
                'desc' => 'MPV hybrid lega & nyaman untuk perjalanan keluarga.',
            ],
            (object) [
                'id' => 'c3',
                'name' => 'Civic RS Turbo',
                'brand' => 'Honda',
                'category' => 'Sedan',
                'price' => 750000,
                'seats' => 5,
                'transmission' => 'Otomatis',
                'status' => 'Tersedia',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80',
                'desc' => 'Sedan sporty dengan interior modern & elegan.',
            ],
            (object) [
                'id' => 'c4',
                'name' => 'Pajero Sport Dakar',
                'brand' => 'Mitsubishi',
                'category' => 'SUV',
                'price' => 950000,
                'seats' => 7,
                'transmission' => 'Otomatis',
                'status' => 'Disewa',
                'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=900&q=80',
                'desc' => 'SUV tangguh untuk segala medan dan perjalanan luar kota.',
            ],
        ]);
    }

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

    /**
     * Data dummy supir.
     */
    private function sampleDrivers()
    {
        return collect([
            (object) [
                'id' => 'd1',
                'name' => 'Hendro Wijaya',
                'experience' => '8 Tahun',
                'languages' => 'Indonesia, Jawa',
                'rating' => '4.9',
                'status' => 'Tersedia',
                'speciality' => 'Wisata Bromo & Luar Kota',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
            ],
            (object) [
                'id' => 'd2',
                'name' => 'Rizky Pratama',
                'experience' => '5 Tahun',
                'languages' => 'Indonesia, Inggris',
                'rating' => '4.8',
                'status' => 'Tersedia',
                'speciality' => 'City Tour & Bandara',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80',
            ],
            (object) [
                'id' => 'd3',
                'name' => 'Slamet Riyadi',
                'experience' => '10 Tahun',
                'languages' => 'Indonesia, Jawa',
                'rating' => '5.0',
                'status' => 'Bertugas',
                'speciality' => 'Perjalanan Dinas & Keluarga',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=400&q=80',
            ],
        ]);
    }

    /**
     * Halaman beranda pelanggan.
     */
    public function home()
    {
        $popularCars = $this->sampleCars()->take(3);
        $packages = $this->samplePackages();
        $drivers = $this->sampleDrivers();
        $routes = $this->sampleRoutes();

        return view('customer.home', compact('popularCars', 'packages', 'drivers', 'routes'));
    }

    /**
     * Halaman katalog mobil & rute.
     */
    public function catalog(Request $request)
    {
        $cars = $this->sampleCars();
        $routes = $this->sampleRoutes();
        $categories = ['Semua', 'City Car', 'MPV', 'Sedan', 'SUV'];

        if ($request->filled('category') && $request->category !== 'Semua') {
            $cars = $cars->where('category', $request->category);
        }

        $selectedRoute = $routes->firstWhere('id', $request->route_id) ?? $routes->first();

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
        $drivers = $this->sampleDrivers();

        return view('customer.drivers', compact('drivers'));
    }

    /**
     * Halaman form booking.
     */
    public function createBooking()
{
    $cars = Mobil::where('status', 'Tersedia')
        ->orderBy('nama_mobil')
        ->get();

    return view('customer.booking', compact('cars'));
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
        'lokasi_pengambilan' => ['required', 'string', 'max:200'],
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

            Penyewaan::create([
                'kode_booking' => 'RD-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                'user_id' => auth()->id(),
                'mobil_id' => $mobil->id,
                'tanggal_mulai' => $validated['start_date'],
                'tanggal_selesai' => $validated['end_date'],
                'durasi_hari' => $durasi,
                'lokasi_pengambilan' => $validated['lokasi_pengambilan'],
                'layanan' => 'Lepas Kunci',
                'biaya_mobil' => $biayaMobil,
                'biaya_sopir' => 0,
                'total_biaya' => $biayaMobil,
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
                'carName' => $booking->mobil
                    ? $booking->mobil->merek . ' ' . $booking->mobil->nama_mobil
                    : 'Mobil tidak tersedia',
                'start' => $booking->tanggal_mulai->format('Y-m-d'),
                'end' => $booking->tanggal_selesai->format('Y-m-d'),
                'days' => $booking->durasi_hari,
                'paymentMethod' => strtoupper($booking->skema_pembayaran),
                'total' => $booking->total_biaya,
                'dp' => $booking->nominal_dp,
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