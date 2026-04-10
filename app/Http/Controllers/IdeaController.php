<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Services\Logging\ActionLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    public function __construct(private ActionLogService $logger)
    {
    }

    public function index()
    {
        $ideas = Idea::with('user')->latest()->paginate(10);
        return view('ideas.index', compact('ideas'));
    }

    public function create()
    {
        return view('ideas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'application' => ['nullable', 'string', 'max:255'],
        ]);

        // Limite : maximum 2 idées par jour par utilisateur
        $todayCount = Idea::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->count();

        if ($todayCount >= 2) {
            return back()->withErrors([
                'title' => 'Vous ne pouvez pas soumettre plus de 2 idées par jour.',
            ])->withInput();
        }

        $idea = Idea::create([
            'user_id'     => Auth::id(),
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'application' => $request->input('application'),
        ]);

        $this->logger->log(Auth::id(), 'Création idée', $idea->id, null, null, null, $request);

        return redirect()->route('ideas.show', $idea)->with('status', 'Idée créée avec succès.');
    }

    public function show(Idea $idea)
    {
        $idea->load('comments.user');
        return view('ideas.show', compact('idea'));
    }

    public function edit(Idea $idea)
    {
        $this->authorize('update', $idea);
        return view('ideas.edit', compact('idea'));
    }

    public function update(Request $request, Idea $idea)
    {
        $this->authorize('update', $idea);

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'application' => ['nullable', 'string', 'max:255'],
        ]);

        $idea->update([
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'application' => $request->input('application'),
        ]);

        $this->logger->log(Auth::id(), 'Modification idée', $idea->id, null, null, null, $request);

        return redirect()->route('ideas.show', $idea)->with('status', 'Idée mise à jour.');
    }

    public function destroy(Idea $idea)
    {
        $this->authorize('delete', $idea);
        $ideaId = $idea->id;
        $idea->delete();

        $this->logger->log(Auth::id(), 'Suppression idée', $ideaId, null, null, null, request());

        return redirect()->route('ideas.index')->with('status', 'Idée supprimée.');
    }
}
