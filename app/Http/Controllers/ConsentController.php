<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsentController extends Controller
{
    /**
     * Enregistrer le consentement de l'utilisateur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'choix' => 'required|in:accepte,refuse',
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            $user->choix_cookies = $validated['choix'];
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Consentement enregistré',
        ]);
    }

    /**
     * Vérifier si l'utilisateur a déjà donné son consentement
     */
    public function status(Request $request)
    {
        if (Auth::check()) {
            $choix = Auth::user()->choix_cookies;

            if ($choix) {
                return response()->json([
                    'has_consent' => true,
                    'choix' => $choix,
                ]);
            }
        }

        return response()->json(['has_consent' => false]);
    }

    /**
     * Réinitialiser le consentement (pour permettre de modifier)
     */
    public function reset(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->choix_cookies = null;
            $user->save();
        }

        return response()->json(['success' => true]);
    }
}
