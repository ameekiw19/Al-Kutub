<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\DiscussionReply;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminDiscussionController extends Controller
{
    public function index()
    {
        $discussions = Discussion::with(['user', 'kitab'])
            ->withCount('replies')
            ->latest()
            ->paginate(15);

        return view('admin.discussions.index', compact('discussions'));
    }

    public function show($id)
    {
        $discussion = Discussion::with(['user', 'kitab', 'replies.user'])->findOrFail($id);
        return view('admin.discussions.show', compact('discussion'));
    }

    public function togglePin($id)
    {
        $discussion = Discussion::findOrFail($id);
        $discussion->is_pinned = !$discussion->is_pinned;
        $discussion->save();

        return back()->with('success', $discussion->is_pinned ? 'Diskusi disematkan!' : 'Sematkan diskusi dilepas!');
    }

    public function destroy($id)
    {
        $discussion = Discussion::findOrFail($id);
        
        AuditLog::logAdminAction('discussion_deleted', $discussion, [
            'title' => $discussion->title,
            'user' => $discussion->user->username ?? 'Unknown'
        ]);

        $discussion->delete();

        return redirect()->route('admin.discussions.index')->with('success', 'Diskusi berhasil dihapus!');
    }

    public function destroyReply($id)
    {
        $reply = DiscussionReply::findOrFail($id);
        $id_discussion = $reply->id_discussion;

        AuditLog::logAdminAction('discussion_reply_deleted', $reply, [
            'content_preview' => substr($reply->content, 0, 50),
            'user' => $reply->user->username ?? 'Unknown'
        ]);

        $reply->delete();

        return back()->with('success', 'Balasan berhasil dihapus!');
    }
}
