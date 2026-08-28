<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContentService;

class CategorieController extends Controller
{
    // Méthodes d'affichage des catégories
    public function afficherMovies()
    {
        $movies = ContentService::getCategory('cinemaData');
        return view('movies', ['movies' => $movies]);
    }

    public function afficherBooks()
    {
        $books = ContentService::getCategory('booksData');
        return view('books', ['books' => $books]);
    }

    public function afficherManga()
    {
        $manga = ContentService::getCategory('mangasData');
        return view('manga', ['manga' => $manga]);
    }

    public function afficherGames()
    {
        $games = ContentService::getCategory('gamesData');
        return view('games', ['games' => $games]);
    }

    public function afficherSeries()
    {
        $series = ContentService::getCategory('serieData');
        return view('series', ['series' => $series]);
    }

    public function afficherDocumentaries()
    {
        $documentaries = ContentService::getCategory('documentariesData');
        return view('documentaries', ['documentaries' => $documentaries]);
    }

    public function afficherMusic()
    {
        $music = ContentService::getCategory('musicsData');
        return view('music', ['music' => $music]);
    }

    public function afficherAnime()
    {
        $anime = ContentService::getCategory('animeData');
        return view('anime', ['anime' => $anime]);
    }

    // Méthodes de détail
    public function showMovieDetail($id)
    {
        $movie = ContentService::getItem('cinemaData', $id);
        return view('detail', ['item' => $movie, 'type' => 'movie']);
    }

    public function showSerieDetail($id)
    {
        $serie = ContentService::getItem('serieData', $id);
        return view('detail', ['item' => $serie, 'type' => 'serie']);
    }

    public function showGameDetail($id)
    {
        $game = ContentService::getItem('gamesData', $id);
        return view('detail', ['item' => $game, 'type' => 'game']);
    }

    public function showAnimeDetail($id)
    {
        $anime = ContentService::getItem('animeData', $id);
        return view('detail', ['item' => $anime, 'type' => 'anime']);
    }

    public function showMangaDetail($id)
    {
        $manga = ContentService::getItem('mangasData', $id);
        return view('detail', ['item' => $manga, 'type' => 'manga']);
    }

    public function showMusicDetail($id)
    {
        $music = ContentService::getItem('musicsData', $id);
        return view('detail', ['item' => $music, 'type' => 'music']);
    }

    public function showDocumentaryDetail($id)
    {
        $documentary = ContentService::getItem('documentariesData', $id);
        return view('detail', ['item' => $documentary, 'type' => 'documentary']);
    }

    public function showBookDetail($id)
    {
        $book = ContentService::getItem('booksData', $id);
        return view('detail', ['item' => $book, 'type' => 'book']);
    }

    // Page d'accueil
    public function home()
    {
        $userPreferences = auth()->user()->preferences ?? null;

        $allContent = [];
        if ($userPreferences) {
            foreach ($userPreferences->selected_categories as $category) {
                $dataKey = $this->getDataKey($category);
                $allContent[$category] = $this->filterContent(
                    ContentService::getCategory($dataKey),
                    $userPreferences
                );
            }
        } else {
            // Contenu par défaut si pas de préférences
            $allContent['movies'] = ContentService::getCategory('cinemaData');
            $allContent['books'] = ContentService::getCategory('booksData');
            $allContent['music'] = ContentService::getCategory('musicsData');
        }

        return view('home', [
            'contentByVibe' => $this->organizeByVibe($allContent),
            'userPreferences' => $userPreferences
        ]);
    }

    // Recommandations
    public function recommendations()
    {
        $userPreferences = auth()->user()->preferences;
        
        if (!$userPreferences) {
            return redirect()->route('home');
        }

        $recommendations = [];
        foreach ($userPreferences->selected_categories as $category) {
            $dataKey = $this->getDataKey($category);
            $recommendations[$category] = $this->filterContent(
                ContentService::getCategory($dataKey),
                $userPreferences
            );
        }

        return view('recommendations', [
            'recommendations' => $recommendations,
            'userPreferences' => $userPreferences
        ]);
    }

    // Méthodes privées utilitaires
    private function getDataKey($category)
    {
        $mapping = [
            'movies' => 'cinemaData',
            'series' => 'serieData',
            'anime' => 'animeData',
            'manga' => 'mangasData',
            'games' => 'gamesData',
            'music' => 'musicsData',
            'documentaries' => 'documentariesData',
            'books' => 'booksData'
        ];

        return $mapping[$category] ?? $category;
    }

    private function filterContent($items, $preferences)
    {
        return collect($items)->filter(function($item) use ($preferences) {
            $genreMatch = empty($preferences->selected_genres) || 
                         count(array_intersect($item['genres'], $preferences->selected_genres)) > 0;
            
            $vibeMatch = in_array($item['vibe'], $preferences->selected_vibes);
            
            return $genreMatch && $vibeMatch;
        })->values()->all();
    }

    private function organizeByVibe($content)
    {
        $organized = [];
        foreach ($content as $category => $items) {
            foreach ($items as $item) {
                if (!isset($organized[$item['vibe']])) {
                    $organized[$item['vibe']] = [];
                }
                $organized[$item['vibe']][] = $item;
            }
        }
        return $organized;
    }
}