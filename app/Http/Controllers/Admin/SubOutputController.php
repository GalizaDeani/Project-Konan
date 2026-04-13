<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubOutput;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class SubOutputController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $subOutputs = SubOutput::with('output.kegiatan.program')->get();
        $outputs = Output::all();
        $kegiatans = Kegiatan::all();
        $programs = Program::all();

        return view('admin.kelola_master.anggaran.sub_output.index', compact(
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
            'output_id' => 'required|exists:outputs,id',
            'kode_sub_output' => 'required',
            'uraian_sub_output' => 'required',
        ]);

        SubOutput::create([
            'output_id' => $request->output_id,
            'kode_sub_output' => $request->kode_sub_output,
            'uraian_sub_output' => $request->uraian_sub_output,
        ]);

        return redirect()->back()->with('success', 'Sub Output berhasil ditambahkan!');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'output_id' => 'required|exists:outputs,id',
            'kode_sub_output' => 'required',
            'uraian_sub_output' => 'required',
        ]);

        $sub = SubOutput::findOrFail($id);

        $sub->update([
            'output_id' => $request->output_id,
            'kode_sub_output' => $request->kode_sub_output,
            'uraian_sub_output' => $request->uraian_sub_output,
        ]);

        return redirect()->back()->with('success', 'Sub Output berhasil diupdate!');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $sub = SubOutput::findOrFail($id);
        $sub->delete();

        return redirect()->back()->with('success', 'Sub Output berhasil dihapus!');
    }
}