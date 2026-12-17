<?php
namespace App\Http\Controllers;

use App\Models\CyberAlert;
use App\Models\EducationArticle;
use App\Models\ForumThread;
use App\Models\IncidentReport;
use App\Models\SopDocument;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function profile()
    {
        $members = TeamMember::all();
        return view('profile', compact('members'));
    }

    public function peringatan()
    {
        $alerts = CyberAlert::latest()->get();
        return view('peringatansiber', compact('alerts'));
    }

    public function edukasi()
    {
        $articles = EducationArticle::latest()->get();
        $sops = SopDocument::where('kategori_halaman', 'edukasi')->get();
        return view('edukasi', compact('articles', 'sops'));
    }

    public function hubungikami()
    {
        $threads = ForumThread::where('is_approved', true)->latest()->get();
        $sops = SopDocument::where('kode_sop', 'like', 'SOP-LAP%')->get();
        return view('hubungikami', compact('threads', 'sops'));
    }

    public function storeIncident(Request $request)
    {
        $data = $request->validate([
            'instansi' => 'required|string|max:150',
            'tlp' => 'required|in:TLP:RED,TLP:AMBER,TLP:GREEN',
            'kritikalitas' => 'required|in:P1,P2,P3',
            'jenis_insiden' => 'required|string|max:120',
            'kronologi' => 'required|string',
        ]);

        $data['ticket_code'] = 'INC-' . now()->format('Ymd') . '-' . str_pad(IncidentReport::count() + 1, 3, '0', STR_PAD_LEFT);
        IncidentReport::create($data);

        return back()->with('success', 'Laporan insiden berhasil dikirim dengan nomor tiket ' . $data['ticket_code']);
    }

    public function storeForum(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'instansi' => 'required|string|max:150',
            'email' => 'required|email',
            'kategori' => 'required|string|max:100',
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
        ]);

        ForumThread::create($data);
        return back()->with('success', 'Laporan berhasil dikirim ke papan forum.');
    }
}
