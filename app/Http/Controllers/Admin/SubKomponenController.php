<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubKomponen;
use App\Models\Komponen;
use App\Models\SubOutput;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class SubKomponenController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $subKomponens = SubKomponen::with('komponen.subOutput.output.kegiatan.program')->get();

        $komponens = Komponen::all();
        $subOutputs = SubOutput::all();
        $outputs = Output::all();
        $kegiatans = Kegiatan::all();
        $programs = Program::all();

        return view('admin.kelola_master.anggaran.sub_komponen.index', compact(
            'subKomponens',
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
            'komponen_id' => 'required|exists:komponens,id',
            'kode_sub_komponen' => 'required',
            'uraian_sub_komponen' => 'required',
        ]);

        SubKomponen::create([
            'komponen_id' => $request->komponen_id,
            'kode_sub_komponen' => $request->kode_sub_komponen,
            'uraian_sub_komponen' => $request->uraian_sub_komponen,
        ]);

        return redirect()->back()->with('success', 'Sub Komponen berhasil ditambahkan!');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'komponen_id' => 'required|exists:komponens,id',
            'kode_sub_komponen' => 'required',
            'uraian_sub_komponen' => 'required',
        ]);

        $subKomponen = SubKomponen::findOrFail($id);

        $subKomponen->update([
            'komponen_id' => $request->komponen_id,
            'kode_sub_komponen' => $request->kode_sub_komponen,
            'uraian_sub_komponen' => $request->uraian_sub_komponen,
        ]);

        return redirect()->back()->with('success', 'Sub Komponen berhasil diupdate!');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $subKomponen = SubKomponen::findOrFail($id);
        $subKomponen->delete();

        return redirect()->back()->with('success', 'Sub Komponen berhasil dihapus!');
    }
}