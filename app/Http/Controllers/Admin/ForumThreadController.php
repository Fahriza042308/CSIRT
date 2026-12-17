<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;

class ForumThreadController extends Controller
{
    public function index()
    {
        $threads = ForumThread::latest()->paginate(10);
        return view('admin.forum.index', compact('threads'));
    }

    public function toggle(ForumThread $forum)
    {
        $forum->update(['is_approved' => !$forum->is_approved]);
        return back()->with('success', 'Status tampilan thread diperbarui.');
    }

    public function destroy(ForumThread $forum)
    {
        $forum->delete();
        return back()->with('success', 'Thread forum berhasil dihapus.');
    }
}
