<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tugas_jawaban', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('tahapan_id')->nullable();
            $table->string('file_jawaban')->nullable();
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_submit')->nullable();
            $table->enum('status', ['menunggu','dinilai','revisi'])->default('menunggu');
            $table->timestamps();

            $table->foreign('tugas_id')->references('id')->on('tugas')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tahapan_id')->references('id')->on('tugas_tahapan')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas_jawabans');
    }
};
