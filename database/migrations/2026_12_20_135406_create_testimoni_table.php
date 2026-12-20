<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimoni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('penyewaan_id')
                ->nullable()
                ->constrained('penyewaan')
                ->nullOnDelete();
            $table->string('nama_pelanggan', 120);
            $table->string('peran', 100)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('komentar');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};