<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormPermohonan extends Model
{
    use HasFactory;

    protected $fillable = [
        "form_tipe_surat_permohonan",
        "instansi_pemohon",
        "nama_lengkap",
        "nomor_induk_pegawai",
        "jabatan",
        "nomor_telepon",
        "file_pdf"
    ];

    public function tipeSurat()
    {
        return $this->belongsTo(TipeSuratPermohonan::class, 'form_tipe_surat_permohonan');
    }
}
