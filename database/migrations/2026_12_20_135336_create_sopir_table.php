<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sopir', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sopir', 120);
            $table->string('phone', 25);
            $table->string('no_sim', 50)->unique();
            $table->text('alamat')->nullable();
            $table->decimal('tarif_per_hari', 12, 2)->default(150000);
            $table->enum('status', ['Tersedia', 'Bertugas', 'Nonaktif'])->default('Tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sopir');
    }
};