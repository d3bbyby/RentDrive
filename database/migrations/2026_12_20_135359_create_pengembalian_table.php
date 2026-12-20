<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewaan_id')
                ->unique()
                ->constrained('penyewaan')
                ->cascadeOnDelete();
            $table->date('tanggal_kembali_aktual');
            $table->time('jam_kembali_aktual')->nullable();
            $table->unsignedSmallInteger('keterlambatan_jam')->default(0);
            $table->decimal('denda_keterlambatan', 12, 2)->default(0);
            $table->decimal('denda_kerusakan', 12, 2)->default(0);
            $table->decimal('total_denda', 12, 2)->default(0);
            $table->enum('kondisi_kendaraan', ['Baik', 'Perlu Perawatan', 'Rusak'])->default('Baik');
            $table->text('catatan_pengembalian')->nullable();
            $table->foreignId('dikonfirmasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};