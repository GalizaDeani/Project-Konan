<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{

    public function index()
    {
        $programs = Program::all();
        return view('admin.kelola_master.anggaran.program.index', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_program' => 'required',
            'uraian_program' => 'required'
        ]);

        Program::create($request->all());

        return redirect()->back()->with('success','Program berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);

        $program->update($request->all());

        return redirect()->back()->with('success','Program berhasil diupdate');
    }

    public function destroy($id)
    {
        Program::destroy($id);

        return redirect()->back()->with('success','Program berhasil dihapus');
    }

}