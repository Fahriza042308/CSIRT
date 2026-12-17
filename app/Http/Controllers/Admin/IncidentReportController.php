<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class IncidentReportController extends Controller
{
    public function index(Request $request)
    {
        $query = IncidentReport::latest();

        if ($request->filled('tlp')) {
            $query->where('tlp', $request->tlp);
        }
        if ($request->filled('kritikalitas')) {
            $query->where('kritikalitas', $request->kritikalitas);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $incidents = $query->paginate(10);
        return view('admin.incidents.index', compact('incidents'));
    }

    public function show(IncidentReport $incident)
    {
        return view('admin.incidents.show', compact('incident'));
    }

    public function update(Request $request, IncidentReport $incident)
    {
        $data = $request->validate([
            'status' => 'required|in:Menunggu Triase,Ditangani,Selesai',
            'catatan_soc' => 'nullable|string',
        ]);

        $incident->update($data);
        return redirect()->route('admin.incidents.index')->with('success', "Tiket {$incident->ticket_code} berhasil diperbarui.");
    }

    public function destroy(IncidentReport $incident)
    {
        $incident->delete();
        return back()->with('success', 'Laporan insiden dihapus.');
    }
}
