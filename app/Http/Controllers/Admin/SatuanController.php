<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    /**
     * Tampilkan halaman utama (dengan pagination)
     */
    public function index()
    {
        $data = Satuan::orderBy('id', 'desc')->paginate(10);
        return view('admin.satuan.index', compact('data'));
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|unique:satuan,nama_satuan'
        ]);

        Satuan::create([
            'nama_satuan' => strtoupper($request->nama_satuan)
        ]);

        return back()->with('success', 'Data satuan berhasil ditambahkan');
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|unique:satuan,nama_satuan,' . $id
        ]);

        $satuan = Satuan::findOrFail($id);

        $satuan->update([
            'nama_satuan' => strtoupper($request->nama_satuan)
        ]);

        return back()->with('success', 'Data satuan berhasil diupdate');
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $satuan = Satuan::findOrFail($id);
        $satuan->delete();

        return back()->with('success', 'Data satuan berhasil dihapus');
    }
}