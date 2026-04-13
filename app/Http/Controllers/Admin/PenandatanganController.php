<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Signature;

class PenandatanganController extends Controller
{
    // MENAMPILKAN DATA
    public function index()
    {
        $penandatangan = Signature::latest()->get(); 
        
        return view('admin.penandatangan.index', compact('penandatangan'));
    }

    // MENYIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:100'
        ]);

        Signature::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan
        ]);

        return back()->with('success', 'Data penandatangan berhasil ditambahkan!');
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $penandatangan = Signature::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:100'
        ]);

        $penandatangan->update([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
        ]);

        return back()->with('success', 'Data berhasil diperbarui!');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        Signature::destroy($id); 
        
        return back()->with('success', 'Data penandatangan berhasil dihapus');
    }
}