<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::all();
        return view('admin.team.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'jabatan' => 'required|string|max:120',
            'inisial' => 'required|string|max:4',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = $request->hasFile('foto')
            ? 'storage/' . $request->file('foto')->store('team', 'public')
            : null;

        TeamMember::create([
            'nama' => $data['nama'],
            'jabatan' => $data['jabatan'],
            'inisial' => strtoupper($data['inisial']),
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Anggota tim ditambahkan.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.team.edit', compact('team'));
    }

    public function update(Request $request, TeamMember $team)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'jabatan' => 'required|string|max:120',
            'inisial' => 'required|string|max:4',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($team->foto_path && str_starts_with($team->foto_path, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $team->foto_path));
            }
            $team->foto_path = 'storage/' . $request->file('foto')->store('team', 'public');
        }

        $team->update([
            'nama' => $data['nama'],
            'jabatan' => $data['jabatan'],
            'inisial' => strtoupper($data['inisial']),
            'foto_path' => $team->foto_path,
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Data anggota tim diperbarui.');
    }

    public function destroy(TeamMember $team)
    {
        if ($team->foto_path && str_starts_with($team->foto_path, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $team->foto_path));
        }
        $team->delete();
        return back()->with('success', 'Anggota tim dihapus.');
    }
}
