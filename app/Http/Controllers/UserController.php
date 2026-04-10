<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Logging\ActionLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct(private ActionLogService $logger)
    {
    }

    public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $users = User::withCount(['ideas', 'comments'])
            ->when($keyword, fn($q) => $q
                ->where('name', 'like', '%' . $keyword . '%')
                ->orWhere('email', 'like', '%' . $keyword . '%')
            )
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users', 'keyword'));
    }

    public function toggleAdmin(User $user)
    {
        // Empêcher de se rétrograder soi-même
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas modifier votre propre rôle.']);
        }

        $user->update(['is_admin' => !$user->is_admin]);

        $action = $user->is_admin ? 'Promotion admin' : 'Rétrogradation admin';
        $this->logger->log(Auth::id(), $action . ' — ' . $user->email, null, null, null, null, request());

        return back()->with('status', "Rôle de {$user->name} mis à jour.");
    }

    public function destroy(User $user)
    {
        // Empêcher de supprimer son propre compte depuis ici
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte depuis cette interface.']);
        }

        $email = $user->email;
        $user->delete(); // cascade : supprime idées et commentaires

        $this->logger->log(Auth::id(), 'Suppression compte — ' . $email, null, null, null, null, request());

        return back()->with('status', "Compte {$email} supprimé.");
    }
}
