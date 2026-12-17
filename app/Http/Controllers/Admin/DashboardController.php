<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CyberAlert;
use App\Models\EducationArticle;
use App\Models\ForumThread;
use App\Models\IncidentReport;
use App\Models\SopDocument;
use App\Models\TeamMember;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalIncidents' => IncidentReport::count(),
            'openIncidents' => IncidentReport::where('status', '!=', 'Selesai')->count(),
            'criticalIncidents' => IncidentReport::where('kritikalitas', 'P1')->where('status', '!=', 'Selesai')->count(),
            'totalAlerts' => CyberAlert::count(),
            'totalArticles' => EducationArticle::count(),
            'totalSops' => SopDocument::count(),
            'totalMembers' => TeamMember::count(),
            'totalThreads' => ForumThread::count(),
            'recentIncidents' => IncidentReport::latest()->take(5)->get(),
        ]);
    }
}
