<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PengaturanController extends Controller
{
    /**
     * Tampilkan halaman pengaturan website.
     */
    public function index()
    {
        try {
            $pengaturan = Pengaturan::query()->pluck('value', 'key');

            return view('admin.settings', compact('pengaturan'));
        } catch (Throwable $e) {
            Log::error('Gagal memuat pengaturan website: ' . $e->getMessage());

            return view('admin.settings', ['pengaturan' => collect()]);
        }
    }

    /**
     * Simpan atau perbarui daftar pengaturan website.
     */
    public function update(Request $request)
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
                Pengaturan::setValue($key, $value, 'general', ucwords(str_replace('_', ' ', $key)));
            }

            return back()->with('success', 'Pengaturan website berhasil disimpan.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan pengaturan website: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal menyimpan pengaturan website.');
        }
    }
}