<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SopDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SopDocumentController extends Controller
{
    public function index()
    {
        $sops = SopDocument::latest()->paginate(10);
        return view('admin.sop.index', compact('sops'));
    }

    public function create()
    {
        return view('admin.sop.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_sop' => 'required|string|max:30',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:255',
            'kategori_halaman' => 'required|in:edukasi,pelaporan',
            'file_pdf' => 'required|mimes:pdf|max:5120',
        ]);

        $path = $request->file('file_pdf')->store('sop', 'public');

        SopDocument::create([
            'kode_sop' => $data['kode_sop'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kategori_halaman' => $data['kategori_halaman'],
            'file_path' => $path,
        ]);

        return redirect()->route('admin.sop.index')->with('success', 'Dokumen PDF SOP berhasil diunggah.');
    }

    public function edit(SopDocument $sop)
    {
        return view('admin.sop.edit', compact('sop'));
    }

    public function update(Request $request, SopDocument $sop)
    {
        $data = $request->validate([
            'kode_sop' => 'required|string|max:30',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:255',
            'kategori_halaman' => 'required|in:edukasi,pelaporan',
            'file_pdf' => 'nullable|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('file_pdf')) {
            Storage::disk('public')->delete($sop->file_path);
            $sop->file_path = $request->file('file_pdf')->store('sop', 'public');
        }

        $sop->update([
            'kode_sop' => $data['kode_sop'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kategori_halaman' => $data['kategori_halaman'],
            'file_path' => $sop->file_path,
        ]);

        return redirect()->route('admin.sop.index')->with('success', 'Dokumen SOP berhasil diperbarui.');
    }

    public function destroy(SopDocument $sop)
    {
        Storage::disk('public')->delete($sop->file_path);
        $sop->delete();
        return back()->with('success', 'Dokumen SOP dihapus.');
    }
}
