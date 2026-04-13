<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Detil;
use App\Models\Akun;
use App\Models\SubKomponen;
use App\Models\Komponen;
use App\Models\SubOutput;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class DetilController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $detils = Detil::with(
            'akun.subKomponen.komponen.subOutput.output.kegiatan.program'
        )->get();

        $akuns = Akun::all();
        $subKomponens = SubKomponen::all();
        $komponens = Komponen::all();
        $subOutputs = SubOutput::all();
        $outputs = Output::all();
        $kegiatans = Kegiatan::all();
        $programs = Program::all();

        return view('admin.kelola_master.anggaran.detil.index', compact(
            'detils',
            'akuns',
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
            'akun_id' => 'required|exists:akuns,id',
            'kode_detil' => 'required',
            'uraian' => 'required',
        ]);

        Detil::create([
            'akun_id' => $request->akun_id,
            'kode_detil' => $request->kode_detil,
            'uraian' => $request->uraian,
        ]);

        return back()->with('success','Detil berhasil ditambahkan!');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'akun_id' => 'required|exists:akuns,id',
            'kode_detil' => 'required',
            'uraian' => 'required',
        ]);

        $detil = Detil::findOrFail($id);

        $detil->update([
            'akun_id' => $request->akun_id,
            'kode_detil' => $request->kode_detil,
            'uraian' => $request->uraian,
        ]);

        return back()->with('success','Detil berhasil diupdate!');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $detil = Detil::findOrFail($id);
        $detil->delete();

        return back()->with('success','Detil berhasil dihapus!');
    }
}