<?php

namespace App\Http\Controllers;

use App\Models\KategoriMobil;
use App\Models\Kontak;
use App\Models\Mobil;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Penyewaan;
use App\Models\Sopir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class AdminController extends Controller
{
    /**
     * Halaman dashboard utama admin dengan ringkasan KPI dan booking terbaru.
     */
    public function dashboard()
    {
        try {
            $mobilDisewaIds = Penyewaan::whereIn('status_booking', ['Dikonfirmasi', 'Sedang Berjalan'])
                ->whereDate('tanggal_mulai', '<=', now()->toDateString())
                ->whereDate('tanggal_selesai', '>=', now()->toDateString())
                ->pluck('mobil_id')
                ->merge(Mobil::where('status', 'Disewa')->pluck('id'))
                ->unique();

            $stats = [
                'total_mobil' => Mobil::count(),
                'sopir_tersedia' => Sopir::where('status', 'Tersedia')->count(),
                'mobil_disewa' => $mobilDisewaIds->count(),
                'booking_menunggu' => Penyewaan::where('status_booking', 'Menunggu Konfirmasi')->count(),
                'total_pelanggan' => User::where('role', 'customer')->count(),
                'pendapatan' => Pembayaran::whereIn('status_pembayaran', ['DP Terverifikasi', 'Lunas'])->sum('jumlah_bayar'),
                'pesan_belum_dibaca' => Kontak::where('is_read', false)->count(),
            ];

            $recentBookings = Penyewaan::with(['user', 'mobil'])
                ->latest()
                ->take(5)
                ->get();

            return view('admin.overview', compact('stats', 'recentBookings'));
        } catch (Throwable $e) {
            Log::error('Gagal memuat dashboard admin: ' . $e->getMessage());

            return view('admin.overview', [
                'stats' => [
                    'total_mobil' => 0,
                    'sopir_tersedia' => 0,
                    'mobil_disewa' => 0,
                    'booking_menunggu' => 0,
                    'total_pelanggan' => 0,
                    'pendapatan' => 0,
                    'pesan_belum_dibaca' => 0,
                ],
                'recentBookings' => collect(),
            ]);
        }
    }

    /**
     * Daftar data mobil untuk manajemen CRUD di admin.
     */
    public function cars()
    {
        $mobil = Mobil::with('kategori')->latest()->get();
        $kategori = KategoriMobil::orderBy('nama_kategori')->get();

        return view('admin.cars.index', compact('mobil', 'kategori'));
    }

    /**
     * Simpan data mobil baru ke database.
     */
    public function storeCar(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'nullable|exists:kategori_mobil,id',
            'nama_kategori' => 'nullable|string|max:100',
            'nama_mobil' => 'required|string|max:150',
            'merek' => 'required|string|max:100',
            'plat_nomor' => 'required|string|max:20|unique:mobil,plat_nomor',
            'tahun' => 'required|integer|min:2000|max:2030',
            'warna' => 'nullable|string|max:50',
            'kapasitas_penumpang' => 'required|integer|min:1|max:20',
            'transmisi' => 'required|in:Manual,Otomatis',
            'bahan_bakar' => 'nullable|string|max:50',
            'harga_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Disewa,Perawatan',
            'is_popular' => 'nullable|boolean',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto_utama' => 'nullable|image|max:2048',
        ]);

        try {
            $kategoriId = $data['kategori_id'] ?? null;

            if (! $kategoriId) {
                $namaKategori = trim($data['nama_kategori'] ?? 'MPV');
                $kategori = KategoriMobil::firstOrCreate(
                    ['slug' => Str::slug($namaKategori)],
                    ['nama_kategori' => $namaKategori]
                );
                $kategoriId = $kategori->id;
            }

            $fotoPath = null;
            if ($request->hasFile('foto_utama')) {
                $fotoPath = $request->file('foto_utama')->store('mobil', 'public');
            }

            $fasilitasArray = collect(explode(',', (string) ($data['fasilitas'] ?? '')))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all();

            Mobil::create([
                'kategori_id' => $kategoriId,
                'nama_mobil' => $data['nama_mobil'],
                'merek' => $data['merek'],
                'plat_nomor' => strtoupper($data['plat_nomor']),
                'tahun' => $data['tahun'],
                'warna' => $data['warna'] ?? null,
                'kapasitas_penumpang' => $data['kapasitas_penumpang'],
                'transmisi' => $data['transmisi'],
                'bahan_bakar' => $data['bahan_bakar'] ?? 'Bensin',
                'harga_per_hari' => $data['harga_per_hari'],
                'status' => $data['status'],
                'is_popular' => $request->boolean('is_popular'),
                'fasilitas' => $fasilitasArray,
                'deskripsi' => $data['deskripsi'] ?? null,
                'foto_utama' => $fotoPath,
            ]);

            return back()->with('success', 'Data mobil berhasil ditambahkan.');
        } catch (Throwable $e) {
            Log::error('Gagal menambah mobil: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal menambahkan data mobil.');
        }
    }

    /**
     * Perbarui data mobil yang sudah ada.
     */
    public function updateCar(Request $request, Mobil $mobil)
    {
        $data = $request->validate([
            'kategori_id' => 'nullable|exists:kategori_mobil,id',
            'nama_mobil' => 'required|string|max:150',
            'merek' => 'required|string|max:100',
            'plat_nomor' => 'required|string|max:20|unique:mobil,plat_nomor,' . $mobil->id,
            'tahun' => 'required|integer|min:2000|max:2030',
            'warna' => 'nullable|string|max:50',
            'kapasitas_penumpang' => 'required|integer|min:1|max:20',
            'transmisi' => 'required|in:Manual,Otomatis',
            'bahan_bakar' => 'nullable|string|max:50',
            'harga_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Disewa,Perawatan',
            'is_popular' => 'nullable|boolean',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto_utama' => 'nullable|image|max:2048',
        ]);

        try {
            $fotoPath = $mobil->foto_utama;
            if ($request->hasFile('foto_utama')) {
                if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                    Storage::disk('public')->delete($fotoPath);
                }
                $fotoPath = $request->file('foto_utama')->store('mobil', 'public');
            }

            $fasilitasArray = collect(explode(',', (string) ($data['fasilitas'] ?? '')))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all();

            $mobil->update([
                'kategori_id' => $data['kategori_id'] ?? $mobil->kategori_id,
                'nama_mobil' => $data['nama_mobil'],
                'merek' => $data['merek'],
                'plat_nomor' => strtoupper($data['plat_nomor']),
                'tahun' => $data['tahun'],
                'warna' => $data['warna'] ?? $mobil->warna,
                'kapasitas_penumpang' => $data['kapasitas_penumpang'],
                'transmisi' => $data['transmisi'],
                'bahan_bakar' => $data['bahan_bakar'] ?? $mobil->bahan_bakar,
                'harga_per_hari' => $data['harga_per_hari'],
                'status' => $data['status'],
                'is_popular' => $request->boolean('is_popular'),
                'fasilitas' => $fasilitasArray,
                'deskripsi' => $data['deskripsi'] ?? $mobil->deskripsi,
                'foto_utama' => $fotoPath,
            ]);

            return back()->with('success', 'Data mobil berhasil diperbarui.');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui mobil: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal memperbarui data mobil.');
        }
    }

    /**
     * Toggle status mobil populer untuk ditampilkan di beranda.
     */
    public function toggleCarPopular(Mobil $mobil)
    {
        try {
            $mobil->update(['is_popular' => ! $mobil->is_popular]);

            return back()->with('success', "Status populer {$mobil->nama_mobil} diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal mengubah status populer mobil: ' . $e->getMessage());

            return back()->with('error', 'Gagal mengubah status populer mobil.');
        }
    }

    /**
     * Hapus data mobil dari database.
     */
    public function destroyCar(Mobil $mobil)
    {
        try {
            // Cek apakah mobil masih memiliki riwayat penyewaan
            $hasBooking = \Illuminate\Support\Facades\DB::table('penyewaan')
                ->where('mobil_id', $mobil->getKey())
                ->exists();
    
            if ($hasBooking) {
                return back()->with(
                    'error',
                    'Mobil tidak dapat dihapus karena memiliki riwayat penyewaan. Ubah status mobil menjadi tidak tersedia.'
                );
            }
    
            // Simpan lokasi foto
            $foto = $mobil->foto_utama;
    
            // Hapus data mobil
            $mobil->delete();
    
            // Hapus foto setelah data berhasil dihapus
            if ($foto && Storage::disk('public')->exists($foto)) {
                Storage::disk('public')->delete($foto);
            }
    
            return back()->with(
                'success',
                'Data mobil berhasil dihapus.'
            );
    
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus mobil: ' . $e->getMessage());
    
            return back()->with(
                'error',
                'Terjadi kesalahan saat menghapus mobil.'
            );
        }
    }
    /** Daftar sopir yang dipakai customer saat memilih layanan dengan sopir. */
    public function drivers()
    {
        $sopir = Sopir::withCount('penyewaan')->latest()->get();
        return view('admin.drivers', compact('sopir'));
    }

    public function storeDriver(Request $request)
    {
        $data = $request->validate([
            'nama_sopir' => 'required|string|max:120',
            'phone' => 'required|string|max:25|unique:sopir,phone',
            'no_sim' => 'required|string|max:50|unique:sopir,no_sim',
            'alamat' => 'nullable|string|max:1000',
            'tarif_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Bertugas,Nonaktif',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('sopir', 'public');
        }
        Sopir::create($data);

        return back()->with('success', 'Data sopir berhasil ditambahkan.');
    }

    public function updateDriver(Request $request, Sopir $sopir)
    {
        $data = $request->validate([
            'nama_sopir' => 'required|string|max:120',
            'phone' => 'required|string|max:25|unique:sopir,phone,' . $sopir->id,
            'no_sim' => 'required|string|max:50|unique:sopir,no_sim,' . $sopir->id,
            'alamat' => 'nullable|string|max:1000',
            'tarif_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Bertugas,Nonaktif',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($sopir->foto && Storage::disk('public')->exists($sopir->foto)) {
                Storage::disk('public')->delete($sopir->foto);
            }
            $data['foto'] = $request->file('foto')->store('sopir', 'public');
        } else {
            unset($data['foto']);
        }
        $sopir->update($data);

        return back()->with('success', 'Data sopir berhasil diperbarui.');
    }

    public function destroyDriver(Sopir $sopir)
    {
        if ($sopir->penyewaan()->exists()) {
            return back()->with('error', 'Sopir sudah tercatat pada transaksi dan tidak dapat dihapus. Ubah status menjadi Nonaktif.');
        }
        if ($sopir->foto && Storage::disk('public')->exists($sopir->foto)) {
            Storage::disk('public')->delete($sopir->foto);
        }
        $sopir->delete();
        return back()->with('success', 'Data sopir berhasil dihapus.');
    }

    /**
     * Daftar penyewaan untuk diproses oleh admin.
     */
    public function bookings()
    {
        $penyewaan = Penyewaan::with(['user', 'mobil', 'sopir', 'pembayaran'])
            ->latest()
            ->get();

        return view('admin.bookings', compact('penyewaan'));
    }

    /**
     * Perbarui status booking dan sinkronkan status ketersediaan mobil.
     */
    public function updateBookingStatus(Request $request, Penyewaan $penyewaan)
    {
        $data = $request->validate([
            'status_booking' => 'required|in:Menunggu Konfirmasi,Dikonfirmasi,Sedang Berjalan,Selesai,Ditolak,Dibatalkan',
        ]);

        try {
            $penyewaan->update(['status_booking' => $data['status_booking']]);

            if ($penyewaan->mobil) {
                if ($data['status_booking'] === 'Sedang Berjalan') {
                    $penyewaan->mobil->update(['status' => 'Disewa']);
                } elseif (in_array($data['status_booking'], ['Selesai', 'Ditolak', 'Dibatalkan'])) {
                    $penyewaan->mobil->update(['status' => 'Tersedia']);
                }
            }
            if ($penyewaan->sopir) {
                if ($data['status_booking'] === 'Sedang Berjalan') {
                    $penyewaan->sopir->update(['status' => 'Bertugas']);
                } elseif (in_array($data['status_booking'], ['Selesai', 'Ditolak', 'Dibatalkan'])) {
                    $penyewaan->sopir->update(['status' => 'Tersedia']);
                }
            }

            return back()->with('success', "Status booking {$penyewaan->kode_booking} diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui status booking: ' . $e->getMessage());

            return back()->with('error', 'Gagal memperbarui status booking.');
        }
    }

    /**
     * Daftar pembayaran & bukti transfer untuk diverifikasi admin.
     */
    public function payments()
    {
        $pembayaran = Pembayaran::with(['penyewaan.user', 'penyewaan.mobil'])
            ->latest()
            ->get();

        return view('admin.payments', compact('pembayaran'));
    }

    /**
     * Verifikasi pembayaran pelanggan (DP Terverifikasi / Lunas / Ditolak).
     */
    public function verifyPayment(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'status_pembayaran' => 'required|in:DP Terverifikasi,Lunas,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        try {
            $pembayaran->update([
                'status_pembayaran' => $data['status_pembayaran'],
                'catatan_admin' => $data['catatan_admin'] ?? $pembayaran->catatan_admin,
                'diverifikasi_oleh' => auth()->id(),
            ]);

            if (in_array($data['status_pembayaran'], ['DP Terverifikasi', 'Lunas']) && $pembayaran->penyewaan) {
                if ($pembayaran->penyewaan->status_booking === 'Menunggu Konfirmasi') {
                    $pembayaran->penyewaan->update(['status_booking' => 'Dikonfirmasi']);
                }
            }

            return back()->with('success', "Pembayaran {$pembayaran->kode_pembayaran} diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memverifikasi pembayaran: ' . $e->getMessage());

            return back()->with('error', 'Gagal memperbarui status pembayaran.');
        }
    }

    /**
     * Daftar pelanggan dan pesan masuk dari halaman kontak.
     */
    public function customers()
    {
        $pelanggan = User::where('role', 'customer')
            ->withCount('penyewaan')
            ->latest()
            ->get();

        $pesanKontak = Kontak::latest()->get();

        return view('admin.customers', compact('pelanggan', 'pesanKontak'));
    }

    /**
     * Tandai pesan kontak sudah dibaca oleh admin.
     */
    public function markMessageRead(Kontak $kontak)
    {
        try {
            $kontak->update(['is_read' => true]);

            return back()->with('success', 'Pesan ditandai sudah dibaca.');
        } catch (Throwable $e) {
            Log::error('Gagal menandai pesan kontak: ' . $e->getMessage());

            return back()->with('error', 'Gagal memperbarui status pesan.');
        }
    }

    /**
     * Halaman laporan transaksi berdasarkan rentang tanggal.
     */
    public function reports(Request $request)
    {
        $query = Penyewaan::with(['user', 'mobil', 'pembayaran'])->latest();

        if ($request->filled('from')) {
            $query->whereDate('tanggal_mulai', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal_mulai', '<=', $request->to);
        }

        $laporan = $query->get();
        $totalNilai = $laporan->whereNotIn('status_booking', ['Ditolak', 'Dibatalkan'])->sum('total_biaya');

        return view('admin.reports', compact('laporan', 'totalNilai'));
    }

    /**
     * Halaman pengaturan website.
     */
    public function settings()
    {
        $pengaturan = Pengaturan::pluck('value', 'key');

        return view('admin.settings', compact('pengaturan'));
    }

    /**
     * Simpan pengaturan website ke tabel pengaturan.
     */
    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'brand_name' => 'nullable|string|max:120',
            'tagline' => 'nullable|string|max:200',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:255',
            'driver_rate' => 'nullable|numeric|min:0',
            'bank_info' => 'nullable|string|max:255',
        ]);

        try {
            foreach ($data as $key => $value) {
                Pengaturan::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'group' => 'general']
                );
            }

            return back()->with('success', 'Pengaturan website berhasil disimpan.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan pengaturan: ' . $e->getMessage());

            return back()->with('error', 'Gagal menyimpan pengaturan website.');
        }
    }
}