<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dipa;
use Illuminate\Http\Request;

class DipaController extends Controller
{
    public function index()
    {
        $dipas = Dipa::latest()->get();
        return view('admin.dipa.index', compact('dipas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required',
            'no_dipa' => 'required',
            'tanggal_dipa' => 'required|date'
        ]);

        Dipa::create([
            'tahun' => $request->tahun,
            'no_dipa' => $request->no_dipa,
            'tanggal_dipa' => $request->tanggal_dipa
        ]);

        return redirect()
                ->route('dipa.index')
                ->with('success', 'Data DIPA berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required',
            'no_dipa' => 'required',
            'tanggal_dipa' => 'required|date'
        ]);

        $dipa = Dipa::findOrFail($id);

        $dipa->update([
            'tahun' => $request->tahun,
            'no_dipa' => $request->no_dipa,
            'tanggal_dipa' => $request->tanggal_dipa
        ]);

        return redirect()
                ->route('dipa.index')
                ->with('success', 'Data DIPA berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dipa = Dipa::findOrFail($id);
        $dipa->delete();

        return redirect()
                ->route('dipa.index')
                ->with('success', 'Data DIPA berhasil dihapus.');
    }
}