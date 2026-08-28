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
            'categories.*' => 'string|in:anime,manga,movies,series,games,music,documentaries,books'
        ]);

        session(['selected_categories' => $validated['categories']]);

        return redirect()->route('categories');
    }

    public function showCategories(Request $request)
    {
        if (!$request->session()->has('selected_categories')) {
            return redirect()->route('preferences');
        }

        return view('categories', [
            'selectedCategories' => session('selected_categories'),
            'genres' => config('genres'),
            'vibes' => ['emotional', 'intense', 'epic', 'wholesome', 'dark', 'fun']
        ]);
    }

    public function savePreferences(Request $request)
    {
        $validated = $request->validate([
            'genres' => 'required|array',
            'genres.*' => 'array|min:3',
            'vibes' => 'required|array|min:1'
        ]);

        auth()->user()->preferences()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'selected_categories' => session('selected_categories'),
                'selected_genres' => $validated['genres'],
                'selected_vibes' => $validated['vibes']
            ]
        );

        $request->session()->forget('selected_categories');

        return redirect()->route('thankyou');
    }

    public function showThankYou()
    {
        return view('thankyou');
    }
}