<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Template; 
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Str; 

class TemplateController extends Controller
{
    public function index($jenis = null)
    {
        if ($jenis) {
            $templates = Template::where('jenis_template', ucfirst($jenis))
                ->latest()
                ->get();
        } else {
            $templates = Template::latest()->get();
        }

        return view('admin.kelola_template.index', compact('templates', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_template'  => 'required|string|max:50',
            'nama_template'  => 'required|string|max:255',
            'jenis_template' => 'required',
            'file_template'  => 'required|mimes:doc,docx|max:5120', 
        ]);

        $path = $request->file('file_template')->store('templates', 'public');

        Template::create([
            'kode_template'  => $request->kode_template,
            'nama_template'  => $request->nama_template,
            'jenis_template' => $request->jenis_template,
            'file_path'      => $path,
        ]);

        return back()->with('success', 'Berhasil! Template baru telah ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $request->validate([
            'kode_template'  => 'required|string|max:50',
            'nama_template'  => 'required|string|max:255',
            'jenis_template' => 'required',
            'file_template'  => 'nullable|mimes:doc,docx|max:5120',
        ]);

        $data = [
            'kode_template'  => $request->kode_template,
            'nama_template'  => $request->nama_template,
            'jenis_template' => $request->jenis_template,
        ];

        if ($request->hasFile('file_template')) {
            if(Storage::disk('public')->exists($template->file_path)){
                Storage::disk('public')->delete($template->file_path);
            }
            $data['file_path'] = $request->file('file_template')->store('templates', 'public');
        }

        $template->update($data);

        return back()->with('success', 'Data template berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $template = Template::findOrFail($id);
        
        if(Storage::disk('public')->exists($template->file_path)){
            Storage::disk('public')->delete($template->file_path);
        }
        
        $template->delete(); 
        
        return back()->with('success', 'Template berhasil dihapus!');
    }

    public function download($id)
    {
        $template = Template::findOrFail($id);
        
        if (!Storage::disk('public')->exists($template->file_path)) {
            return back()->withErrors(['file' => 'File fisik tidak ditemukan di server.']);
        }

        $nama_baru = Str::slug($template->nama_template) . '.docx';

        return Storage::disk('public')->download($template->file_path, $nama_baru);
    }
}