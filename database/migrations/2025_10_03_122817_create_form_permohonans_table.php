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
        Schema::create('form_permohonans', function (Blueprint $table) {
            $table->id();
            $table->string("form_tipe_surat_permohonan");
            $table->string("instansi_pemohon");
            $table->string("nama_lengkap");
            $table->bigInteger("nomor_induk_pegawai");
            $table->string("jabatan");
            $table->bigInteger("nomor_telepon");
            $table->string("file_pdf");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_permohonans');
    }
};
