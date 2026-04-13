<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\SubKomponen;
use App\Models\Komponen;
use App\Models\SubOutput;
use App\Models\Output;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $akuns = Akun::with('subKomponen.komponen.subOutput.output.kegiatan.program')->get();

        $subKomponens = SubKomponen::all();
        $komponens = Komponen::all();
        $subOutputs = SubOutput::all();
        $outputs = Output::all();
        $kegiatans = Kegiatan::all();
        $programs = Program::all();

        return view('admin.kelola_master.anggaran.akun.index', compact(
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
            'sub_komponen_id' => 'required|exists:sub_komponens,id',
            'kode_akun' => 'required',
            'uraian_akun' => 'required',
        ]);

        Akun::create([
            'sub_komponen_id' => $request->sub_komponen_id,
            'kode_akun' => $request->kode_akun,
            'uraian_akun' => $request->uraian_akun,
        ]);

        return back()->with('success','Akun berhasil ditambahkan!');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'sub_komponen_id' => 'required|exists:sub_komponens,id',
            'kode_akun' => 'required',
            'uraian_akun' => 'required',
        ]);

        $akun = Akun::findOrFail($id);

        $akun->update([
            'sub_komponen_id' => $request->sub_komponen_id,
            'kode_akun' => $request->kode_akun,
            'uraian_akun' => $request->uraian_akun,
        ]);

        return back()->with('success','Akun berhasil diupdate!');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $akun = Akun::findOrFail($id);
        $akun->delete();

        return back()->with('success','Akun berhasil dihapus!');
    }
}