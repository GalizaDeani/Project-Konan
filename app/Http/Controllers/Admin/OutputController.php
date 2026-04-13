<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;   // ⬅️ tambahkan ini
use Illuminate\Http\Request;

class OutputController extends Controller
{
    public function index()
    {
        $outputs   = Output::with('kegiatan.program')->get();
        $programs  = Program::all();                 // ⬅️ untuk dropdown program
        $kegiatans = Kegiatan::with('program')->get();

        return view(
            'admin.kelola_master.anggaran.output.index',
            compact('outputs','programs','kegiatans')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id'   => 'required',
            'kode_output'   => 'required',
            'uraian_output' => 'required'
        ]);

        Output::create([
            'kegiatan_id'   => $request->kegiatan_id,
            'kode_output'   => $request->kode_output,
            'uraian_output' => $request->uraian_output
        ]);

        return redirect()
            ->route('output.index')
            ->with('success','Output berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kegiatan_id'   => 'required',
            'kode_output'   => 'required',
            'uraian_output' => 'required'
        ]);

        $output = Output::findOrFail($id);

        $output->update([
            'kegiatan_id'   => $request->kegiatan_id,
            'kode_output'   => $request->kode_output,
            'uraian_output' => $request->uraian_output
        ]);

        return redirect()
            ->route('output.index')
            ->with('success','Output berhasil diperbarui');
    }

    public function destroy($id)
    {
        $output = Output::findOrFail($id);
        $output->delete();

        return redirect()
            ->route('output.index')
            ->with('success','Output berhasil dihapus');
    }
}