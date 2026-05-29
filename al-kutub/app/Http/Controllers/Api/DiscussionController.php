<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DiscussionController extends Controller
{
    /**
     * List discussions for a specific kitab.
     */
    public function index($id_kitab)
    {
        $discussions = Discussion::with(['user:id,username,profile_picture'])
            ->withCount('replies')
            ->where('id_kitab', $id_kitab)
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($discussion) {
                return [
                    'id_discussion' => (int) ($discussion->id_discussion ?? 0),
                    'id_kitab' => (int) ($discussion->id_kitab ?? 0),
                    'user_id' => (int) ($discussion->user_id ?? 0),
                    'title' => (string) ($discussion->title ?? ''),
                    'content' => (string) ($discussion->content ?? ''),
                    'is_pinned' => (bool) ($discussion->is_pinned ?? false),
                    'replies_count' => (int) ($discussion->replies_count ?? 0),
                    'created_at' => $discussion->created_at ? (string) $discussion->created_at->toIso8601String() : '',
                    'updated_at' => $discussion->updated_at ? (string) $discussion->updated_at->toIso8601String() : '',
                    'user' => $discussion->user ? [
                        'id' => (int) ($discussion->user->id ?? 0),
                        'username' => (string) ($discussion->user->username ?? ''),
                        'profile_picture' => ($discussion->user->profile_picture && $discussion->user->profile_picture !== '') ? (string) url('profile_pictures/' . $discussion->user->profile_picture) : ''
                    ] : []
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $discussions
        ]);
    }

    /**
     * Create a new discussion topic.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_kitab' => 'required|exists:kitab,id_kitab',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $discussion = Discussion::create([
            'id_kitab' => $request->id_kitab,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'is_pinned' => false
        ]);

        $discussion->load('user:id,username,profile_picture');

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dibuat!',
            'data' => [
                'id_discussion' => (int) ($discussion->id_discussion ?? 0),
                'id_kitab' => (int) ($discussion->id_kitab ?? 0),
                'user_id' => (int) ($discussion->user_id ?? 0),
                'title' => (string) ($discussion->title ?? ''),
                'content' => (string) ($discussion->content ?? ''),
                'is_pinned' => (bool) ($discussion->is_pinned ?? false),
                'created_at' => $discussion->created_at ? (string) $discussion->created_at->toIso8601String() : '',
                'updated_at' => $discussion->updated_at ? (string) $discussion->updated_at->toIso8601String() : '',
                'user' => $discussion->user ? [
                    'id' => (int) ($discussion->user->id ?? 0),
                    'username' => (string) ($discussion->user->username ?? ''),
                    'profile_picture' => ($discussion->user->profile_picture && $discussion->user->profile_picture !== '') ? (string) url('profile_pictures/' . $discussion->user->profile_picture) : ''
                ] : []
            ]
        ]);
    }

    /**
     * Show a discussion with its replies.
     */
    public function show($id_discussion)
    {
        $discussion = Discussion::with(['user:id,username,profile_picture'])
            ->findOrFail($id_discussion);

        $replies = DiscussionReply::with(['user:id,username,profile_picture'])
            ->where('id_discussion', $id_discussion)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($reply) {
                return [
                    'id_reply' => (int) ($reply->id_reply ?? 0),
                    'id_discussion' => (int) ($reply->id_discussion ?? 0),
                    'user_id' => (int) ($reply->user_id ?? 0),
                    'content' => (string) ($reply->content ?? ''),
                    'created_at' => $reply->created_at ? (string) $reply->created_at->toIso8601String() : '',
                    'updated_at' => $reply->updated_at ? (string) $reply->updated_at->toIso8601String() : '',
                    'user' => $reply->user ? [
                        'id' => (int) ($reply->user->id ?? 0),
                        'username' => (string) ($reply->user->username ?? ''),
                        'profile_picture' => ($reply->user->profile_picture && $reply->user->profile_picture !== '') ? (string) url('profile_pictures/' . $reply->user->profile_picture) : ''
                    ] : []
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'discussion' => [
                    'id_discussion' => (int) ($discussion->id_discussion ?? 0),
                    'id_kitab' => (int) ($discussion->id_kitab ?? 0),
                    'user_id' => (int) ($discussion->user_id ?? 0),
                    'title' => (string) ($discussion->title ?? ''),
                    'content' => (string) ($discussion->content ?? ''),
                    'is_pinned' => (bool) ($discussion->is_pinned ?? false),
                    'created_at' => $discussion->created_at ? (string) $discussion->created_at->toIso8601String() : '',
                    'updated_at' => $discussion->updated_at ? (string) $discussion->updated_at->toIso8601String() : '',
                    'user' => $discussion->user ? [
                        'id' => (int) ($discussion->user->id ?? 0),
                        'username' => (string) ($discussion->user->username ?? ''),
                        'profile_picture' => ($discussion->user->profile_picture && $discussion->user->profile_picture !== '') ? (string) url('profile_pictures/' . $discussion->user->profile_picture) : ''
                    ] : []
                ],
                'replies' => $replies
            ]
        ]);
    }

    /**
     * Post a reply to a discussion.
     */
    public function reply(Request $request, $id_discussion)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $discussion = Discussion::findOrFail($id_discussion);

        $reply = DiscussionReply::create([
            'id_discussion' => $id_discussion,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        $reply->load('user:id,username,profile_picture');

        return response()->json([
            'success' => true,
            'message' => 'Berhasil membalas diskusi!',
            'data' => [
                'id_reply' => (int) ($reply->id_reply ?? 0),
                'id_discussion' => (int) ($reply->id_discussion ?? 0),
                'user_id' => (int) ($reply->user_id ?? 0),
                'content' => (string) ($reply->content ?? ''),
                'created_at' => $reply->created_at ? (string) $reply->created_at->toIso8601String() : '',
                'updated_at' => $reply->updated_at ? (string) $reply->updated_at->toIso8601String() : '',
                'user' => $reply->user ? [
                    'id' => (int) ($reply->user->id ?? 0),
                    'username' => (string) ($reply->user->username ?? ''),
                    'profile_picture' => ($reply->user->profile_picture && $reply->user->profile_picture !== '') ? (string) url('profile_pictures/' . $reply->user->profile_picture) : ''
                ] : []
            ]
        ]);
    }
}
