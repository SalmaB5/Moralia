<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContentService;

class CategorieController extends Controller
{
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

    public function home()
    {
        $movies = ContentService::getCategory('cinemaData');
        $books = ContentService::getCategory('booksData');
        $music = ContentService::getCategory('musicsData');

        $moviesByVibe = collect($movies)->groupBy('vibe')->take(3);
        $booksByVibe = collect($books)->groupBy('vibe')->take(3);
        $musicByVibe = collect($music)->groupBy('vibe')->take(3);

        return view('home', [
            'moviesByVibe' => $moviesByVibe,
            'booksByVibe' => $booksByVibe,
            'musicByVibe' => $musicByVibe,
        ]);
    }
}