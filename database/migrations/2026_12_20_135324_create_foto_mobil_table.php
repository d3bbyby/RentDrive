<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_mobil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')
                ->constrained('mobil')
                ->cascadeOnDelete();
            $table->string('path_foto');
            $table->string('caption', 150)->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_mobil');
    }
};