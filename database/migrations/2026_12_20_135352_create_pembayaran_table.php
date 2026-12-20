<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewaan_id')
                ->constrained('penyewaan')
                ->cascadeOnDelete();
            $table->string('kode_pembayaran', 40)->unique();
            $table->enum('jenis_pembayaran', ['DP', 'Pelunasan', 'Bayar Penuh'])->default('DP');
            $table->string('metode_pembayaran', 100);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status_pembayaran', [
                'Belum Dibayar',
                'Menunggu Verifikasi',
                'DP Terverifikasi',
                'Lunas',
                'Ditolak'
            ])->default('Belum Dibayar');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};