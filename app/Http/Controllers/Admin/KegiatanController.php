<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{

    public function index()
{
    $kegiatans = Kegiatan::with('program')->get();
    $programs = Program::all();

    return view('admin.kelola_master.anggaran.kegiatan.index',
        compact('kegiatans','programs'));
}

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required',
            'kode_kegiatan' => 'required',
            'uraian_kegiatan' => 'required'
        ]);

        Kegiatan::create([
            'program_id' => $request->program_id,
            'kode_kegiatan' => $request->kode_kegiatan,
            'uraian_kegiatan' => $request->uraian_kegiatan
        ]);

        return redirect()->route('kegiatan.index')
        ->with('success','Kegiatan berhasil ditambahkan');
    }

    public function update(Request $request,$id)
    {

        $kegiatan = Kegiatan::findOrFail($id);

        $kegiatan->update([
            'program_id' => $request->program_id,
            'kode_kegiatan' => $request->kode_kegiatan,
            'uraian_kegiatan' => $request->uraian_kegiatan
        ]);

        return redirect()->route('kegiatan.index')
        ->with('success','Kegiatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kegiatan::destroy($id);

        return redirect()->route('kegiatan.index')
        ->with('success','Kegiatan berhasil dihapus');
    }

}