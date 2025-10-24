<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $comments = $ticket->comments;

        return response()->json($comments);
    }

    public function store(Request $request, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        $user = $request->user();

        if ($user->isCustomer() && $ticket->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'ticket_id' => $ticketId,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment->load('user'),
        ], 201);
    }

    public function destroy(Request $request, $ticketId, $id)
    {
        $comment = Comment::where('ticket_id', $ticketId)->findOrFail($id);

        $user = $request->user();
        if ($comment->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully',
        ]);
    }
}
