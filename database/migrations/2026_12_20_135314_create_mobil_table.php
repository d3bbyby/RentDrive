<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_mobil')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nama_mobil', 150);
            $table->string('merek', 100);
            $table->string('plat_nomor', 20)->unique();
            $table->year('tahun');
            $table->string('warna', 50)->nullable();
            $table->unsignedTinyInteger('kapasitas_penumpang')->default(5);
            $table->enum('transmisi', ['Manual', 'Otomatis'])->default('Otomatis');
            $table->string('bahan_bakar', 50)->default('Bensin');
            $table->decimal('harga_per_hari', 12, 2);
            $table->enum('status', ['Tersedia', 'Disewa', 'Perawatan'])->default('Tersedia');
            $table->boolean('is_popular')->default(false);
            $table->json('fasilitas')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto_utama')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};