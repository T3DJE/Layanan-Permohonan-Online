<?php

namespace App\Http\Controllers;

use App\Models\TipeSuratPermohonan;
use Illuminate\Http\Request;

class TipeSuratPermohonanController extends Controller
{
    public function index(Request $request)
    {
        $all = TipeSuratPermohonan::all();

        $editData = null;
        if ($request->has('edit_id')) {
            $editData = TipeSuratPermohonan::find($request->edit_id);
        }

        return view('admin.index_dashboard_admin', compact('all', 'editData'));
    }


    public function store(Request $request)
    {
        $request->validate([
            "tipe_surat_permohonan" => "required|string|max:255|unique:tipe_surat_permohonans,tipe_surat_permohonan"
        ]);

        TipeSuratPermohonan::create([
            "tipe_surat_permohonan" => $request->tipe_surat_permohonan
        ]);

        return redirect()->route('index_dashboard_admin')->with('success', 'Data berhasil ditambahkan!');
    }

    public function show_id($id)
    {
        $TipeSuratPermohonan = TipeSuratPermohonan::findOrFail($id);
        return view('admin.index_dashboard_admin', compact('TipeSuratPermohonan'));
    }

    public function delete($id)
    {
        $TipeSuratPermohonan = TipeSuratPermohonan::findOrFail($id);
        $TipeSuratPermohonan->delete();
        return redirect()->route('index_dashboard_admin')->with('success', 'Data berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "tipe_surat_permohonan" => "required|string|max:255|unique:tipe_surat_permohonans,tipe_surat_permohonan," . $id
        ]);

        $TipeSuratPermohonan = TipeSuratPermohonan::findOrFail($id);
        $TipeSuratPermohonan->update([
            "tipe_surat_permohonan" => $request->tipe_surat_permohonan
        ]);

        return redirect()->route('index_dashboard_admin')->with('success', 'Data berhasil diupdate!');
    }
}
