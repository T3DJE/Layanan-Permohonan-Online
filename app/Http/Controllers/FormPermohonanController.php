<?php

namespace App\Http\Controllers;

use App\Models\FormPermohonan;
use App\Models\TipeSuratPermohonan;
use Illuminate\Http\Request;

class FormPermohonanController extends Controller
{
    public function index()
    {
        $all = FormPermohonan::all();
        $tipe_surat_permohonan = TipeSuratPermohonan::all();
        return view('user.form_permohonan_online', compact('all', 'tipe_surat_permohonan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            "form_tipe_surat_permohonan" => "required|string|max:255",
            "instansi_pemohon" => "required|string|max:255",
            "nama_lengkap" => "required|string|max:100",
            "nomor_induk_pegawai" => "required|string|max:18",
            "jabatan" => "required|string|max:100",
            "nomor_telepon" => "required|string|max:12",
            "file_pdf" => "required|mimes:pdf|max:10240",
            "g-recaptcha-response" => "required"
        ]);

        // Verifikasi reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $userIp = $request->ip();
        $secret = "6Le79N8rAAAAAOQC1qNHLpD7NmIfvuXVD1pFQaEK";

        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$recaptchaResponse}&remoteip={$userIp}");
        $captchaSuccess = json_decode($verify);

        if (!$captchaSuccess->success) {
            return back()->withErrors(['captcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.'])->withInput();
        }

        // Upload file PDF
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
        } else {
            $filename = null;
        }

        // Simpan data
        $data = FormPermohonan::create([
            "form_tipe_surat_permohonan" => $request->form_tipe_surat_permohonan,
            "instansi_pemohon" => $request->instansi_pemohon,
            "nama_lengkap" => $request->nama_lengkap,
            "nomor_induk_pegawai" => $request->nomor_induk_pegawai,
            "jabatan" => $request->jabatan,
            "nomor_telepon" => $request->nomor_telepon,
            "file_pdf" => $filename
        ]);

        $data->load('tipeSurat');

        // Kirim ke WhatsApp
        $nomor = "628125051798";
        $pesan = "*Notifikasi Surat Permohonan Baru Masuk*" . "%0A" .
            "Jenis Surat: " . $data->tipeSurat->tipe_surat_permohonan . "%0A" .
            "Diajukan oleh Dinas: " . $data->instansi_pemohon . "%0A";

        return redirect()->away("https://wa.me/{$nomor}?text={$pesan}");
    }
}
