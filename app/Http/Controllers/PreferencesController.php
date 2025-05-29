<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPreference;

class PreferencesController extends Controller
{
    public function showPreferences()
    {
        return view('preferences');
    }

    public function processCategories(Request $request)
    {
        $validated = $request->validate([
            'categories' => 'required|array|min:3',
            'categories.*' => 'string|in:anime,manga,film,serie,games,music,documentaries,books'
        ]);

        // Stockage en session
        session(['selected_categories' => $validated['categories']]);

        // Redirection vers la page des catégories
        return redirect()->route('categories');
    }

    public function showCategories(Request $request)
    {
        // Vérifie si les catégories sont en session
        if (!$request->session()->has('selected_categories')) {
            return redirect()->route('preferences');
        }

        return view('categories', [
            'selectedCategories' => session('selected_categories'),
            'genres' => config('genres') // Assurez-vous d'avoir config/genres.php
        ]);
    }

    public function savePreferences(Request $request)
    {
        $validated = $request->validate([
            'genres' => 'required|array',
            'genres.*' => 'array|min:3'
        ]);

        // Enregistrement en base de données
        auth()->user()->preferences()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'selected_categories' => session('selected_categories'),
                'selected_genres' => $validated['genres']
            ]
        );

        // Nettoyage de la session
        $request->session()->forget('selected_categories');

        return redirect()->route('thankyou');
    }

    public function showThankYou()
    {
        return view('thankyou');
    }
}