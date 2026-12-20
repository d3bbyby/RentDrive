<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('mobil_id')
                ->constrained('mobil')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('sopir_id')
                ->nullable()
                ->constrained('sopir')
                ->nullOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->time('jam_pengambilan')->default('09:00:00');
            $table->unsignedSmallInteger('durasi_hari')->default(1);
            $table->string('lokasi_pengambilan', 200);
            $table->enum('layanan', ['Lepas Kunci', 'Dengan Sopir'])->default('Lepas Kunci');
            $table->decimal('biaya_mobil', 12, 2);
            $table->decimal('biaya_sopir', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2);
            $table->decimal('nominal_dp', 12, 2)->default(0);
            $table->enum('skema_pembayaran', ['dp', 'full'])->default('dp');
            $table->enum('status_booking', [
                'Menunggu Konfirmasi',
                'Dikonfirmasi',
                'Sedang Berjalan',
                'Selesai',
                'Ditolak',
                'Dibatalkan'
            ])->default('Menunggu Konfirmasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};