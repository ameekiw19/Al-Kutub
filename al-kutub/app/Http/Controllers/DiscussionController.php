<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiscussionController extends Controller
{
    private function userPayload($user): array
    {
        return [
            'username' => $user->username,
            'profile_picture' => $user->profile_picture,
            'avatar_url' => $user->profile_picture
                ? url('profile_pictures/' . $user->profile_picture)
                : null,
            'initial' => strtoupper(Str::substr((string) $user->username, 0, 1)),
        ];
    }

    /**
     * Store a new discussion.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kitab' => 'required|exists:kitab,id_kitab',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $discussion = Discussion::create([
            'id_kitab' => $request->id_kitab,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'is_pinned' => false
        ]);

        $discussion->load('user');

        if ($request->expectsJson()) {
            return response()->json([
                'reload' => false,
                'discussion' => [
                    'id_discussion' => $discussion->id_discussion,
                    'title' => $discussion->title,
                    'content' => $discussion->content,
                    'created_human' => $discussion->created_at->diffForHumans(),
                    'created_display' => $discussion->created_at->format('d M Y, H:i'),
                    'participants_count' => $discussion->participants_count,
                    'user' => $this->userPayload($discussion->user),
                ],
            ]);
        }

        return redirect()
            ->route('kitab.halaqah', ['id_kitab' => $request->id_kitab, 't' => $discussion->id_discussion])
            ->with('success', 'Diskusi berhasil dibuka di Halaqah!');
    }

    /**
     * Store a reply to a discussion.
     */
    public function reply(Request $request, $id_discussion)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $reply = DiscussionReply::create([
            'id_discussion' => $id_discussion,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        $reply->load('user');

        $discussion = Discussion::with('replies')->findOrFail($id_discussion);

        if ($request->expectsJson()) {
            return response()->json([
                'reply' => [
                    'id_reply' => $reply->id_reply,
                    'content' => $reply->content,
                    'created_human' => $reply->created_at->diffForHumans(),
                    'user' => $this->userPayload($reply->user),
                    'is_me' => (int) $reply->user_id === (int) auth()->id(),
                ],
                'participants_count' => $discussion->fresh(['replies'])->participants_count,
            ]);
        }

        return redirect()
            ->route('kitab.halaqah', ['id_kitab' => $discussion->id_kitab, 't' => $id_discussion])
            ->with('success', 'Balasan berhasil dikirim!');
    }
}
