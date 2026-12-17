<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CyberAlert;
use Illuminate\Http\Request;

class CyberAlertController extends Controller
{
    public function index()
    {
        $alerts = CyberAlert::latest()->paginate(10);
        return view('admin.alerts.index', compact('alerts'));
    }

    public function create()
    {
        return view('admin.alerts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tag' => 'required|string|max:100',
            'severity' => 'required|in:kritis,tinggi,sedang',
            'judul' => 'required|string|max:200',
            'ringkasan' => 'required|string',
            'mitigasi' => 'required|string',
            'gambar_url' => 'nullable|url',
        ]);

        CyberAlert::create($data);
        return redirect()->route('admin.alerts.index')->with('success', 'Peringatan siber ditambahkan.');
    }

    public function edit(CyberAlert $alert)
    {
        return view('admin.alerts.edit', compact('alert'));
    }

    public function update(Request $request, CyberAlert $alert)
    {
        $data = $request->validate([
            'tag' => 'required|string|max:100',
            'severity' => 'required|in:kritis,tinggi,sedang',
            'judul' => 'required|string|max:200',
            'ringkasan' => 'required|string',
            'mitigasi' => 'required|string',
            'gambar_url' => 'nullable|url',
        ]);

        $alert->update($data);
        return redirect()->route('admin.alerts.index')->with('success', 'Peringatan siber diperbarui.');
    }

    public function destroy(CyberAlert $alert)
    {
        $alert->delete();
        return back()->with('success', 'Peringatan siber dihapus.');
    }
}
