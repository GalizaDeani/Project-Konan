<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komponen;
use App\Models\SubOutput;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class KomponenController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $komponens = Komponen::with('subOutput.output.kegiatan.program')->get();

        $subOutputs = SubOutput::all();
        $outputs = Output::all();
        $kegiatans = Kegiatan::all();
        $programs = Program::all();

        return view('admin.kelola_master.anggaran.komponen.index', compact(
            'komponens',
            'subOutputs',
            'outputs',
            'kegiatans',
            'programs'
        ));
    }


    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'sub_output_id' => 'required|exists:sub_outputs,id',
            'kode_komponen' => 'required',
            'uraian_komponen' => 'required',
        ]);

        Komponen::create([
            'sub_output_id' => $request->sub_output_id,
            'kode_komponen' => $request->kode_komponen,
            'uraian_komponen' => $request->uraian_komponen,
        ]);

        return redirect()->back()->with('success', 'Komponen berhasil ditambahkan!');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'sub_output_id' => 'required|exists:sub_outputs,id',
            'kode_komponen' => 'required',
            'uraian_komponen' => 'required',
        ]);

        $komponen = Komponen::findOrFail($id);

        $komponen->update([
            'sub_output_id' => $request->sub_output_id,
            'kode_komponen' => $request->kode_komponen,
            'uraian_komponen' => $request->uraian_komponen,
        ]);

        return redirect()->back()->with('success', 'Komponen berhasil diupdate!');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $komponen = Komponen::findOrFail($id);
        $komponen->delete();

        return redirect()->back()->with('success', 'Komponen berhasil dihapus!');
    }
}