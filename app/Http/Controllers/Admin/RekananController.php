<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rekanan;
use Illuminate\Http\Request;

class RekananController extends Controller
{
    // 🔹 TAMPIL DATA
    public function index()
    {
        $rekanans = Rekanan::all();
        return view('admin.rekanan.index', compact('rekanans'));
    }

    // 🔹 SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
            'alamat_perusahaan' => 'required',
            'bidang_kegiatan' => 'required',
            'penanggungjawab' => 'required',
        ]);

        Rekanan::create($request->all());

        return redirect()->route('rekanan.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, $id)
    {
        $rekanan = Rekanan::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required',
            'alamat_perusahaan' => 'required',
            'bidang_kegiatan' => 'required',
            'penanggungjawab' => 'required',
        ]);

        $rekanan->update($request->all());

        return redirect()->route('rekanan.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    // 🔹 HAPUS DATA
    public function destroy($id)
    {
        $rekanan = Rekanan::findOrFail($id);
        $rekanan->delete();

        return redirect()->back()
                         ->with('success', 'Data berhasil dihapus');
    }

    // 🔹 DETAIL (opsional untuk tombol 👁️)
    public function show($id)
    {
        $rekanan = Rekanan::findOrFail($id);
        return view('admin.rekanan.show', compact('rekanan'));
    }
}