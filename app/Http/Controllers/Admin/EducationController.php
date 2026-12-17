<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $articles = EducationArticle::latest()->paginate(10);
        return view('admin.education.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori' => 'required|in:berita,edukasi,panduan,regulasi',
            'judul' => 'required|string|max:200',
            'ringkasan' => 'required|string',
            'sumber' => 'required|string|max:100',
            'tanggal_publikasi' => 'required|string|max:60',
            'link_sumber' => 'required|url',
            'gambar_url' => 'nullable|url',
        ]);

        EducationArticle::create($data);
        return redirect()->route('admin.education.index')->with('success', 'Artikel edukasi ditambahkan.');
    }

    public function edit(EducationArticle $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    public function update(Request $request, EducationArticle $education)
    {
        $data = $request->validate([
            'kategori' => 'required|in:berita,edukasi,panduan,regulasi',
            'judul' => 'required|string|max:200',
            'ringkasan' => 'required|string',
            'sumber' => 'required|string|max:100',
            'tanggal_publikasi' => 'required|string|max:60',
            'link_sumber' => 'required|url',
            'gambar_url' => 'nullable|url',
        ]);

        $education->update($data);
        return redirect()->route('admin.education.index')->with('success', 'Artikel edukasi diperbarui.');
    }

    public function destroy(EducationArticle $education)
    {
        $education->delete();
        return back()->with('success', 'Artikel edukasi dihapus.');
    }
}
