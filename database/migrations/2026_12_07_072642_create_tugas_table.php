<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tugas');
            $table->string('mata_kuliah');
            $table->text('deskripsi')->nullable();
            $table->date('deadline');
            $table->enum('status', [
                'Belum Dikerjakan',
                'Sedang Dikerjakan',
                'Selesai'
            ])->default('Belum Dikerjakan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
