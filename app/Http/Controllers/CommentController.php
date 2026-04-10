<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Idea;
use App\Services\Logging\ActionLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function __construct(private ActionLogService $logger)
    {
    }

    public function store(Request $request, Idea $idea)
    {
        $request->validate([
            'description' => ['required', 'string', 'max:2000'],
        ]);

        // Limite : maximum 3 commentaires par jour par utilisateur
        $todayCount = Comment::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->count();

        if ($todayCount >= 3) {
            return back()->withErrors([
                'description' => 'Vous ne pouvez pas poster plus de 3 commentaires par jour.',
            ])->withInput();
        }

        $comment = Comment::create([
            'idea_id'     => $idea->id,
            'user_id'     => Auth::id(),
            'description' => $request->input('description'),
        ]);

        $this->logger->log(Auth::id(), 'Création commentaire', $idea->id, $comment->id, null, null, $request);

        return redirect()->route('ideas.show', $idea)->with('status', 'Commentaire ajouté.');
    }

    public function edit(Idea $idea, Comment $comment)
    {
        $this->authorize('update', $comment);
        return view('comments.edit', compact('idea', 'comment'));
    }

    public function update(Request $request, Idea $idea, Comment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([
            'description' => $request->input('description'),
        ]);

        $this->logger->log(Auth::id(), 'Modification commentaire', $idea->id, $comment->id, null, null, $request);

        return redirect()->route('ideas.show', $idea)->with('status', 'Commentaire modifié.');
    }

    public function destroy(Idea $idea, Comment $comment)
    {
        $this->authorize('delete', $comment);
        $commentId = $comment->id;
        $comment->delete();

        $this->logger->log(Auth::id(), 'Suppression commentaire', $idea->id, $commentId, null, null, request());

        return redirect()->route('ideas.show', $idea)->with('status', 'Commentaire supprimé.');
    }
}
