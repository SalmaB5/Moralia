<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\PreferencesController;

// Routes publiques
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


// Routes authentifiées
Route::middleware('auth')->group(function () {
    // Préférences
   
    

    
Route::get('/preferences', [PreferencesController::class, 'showPreferences'])->name('preferences');
Route::post('/process-categories', [PreferencesController::class, 'processCategories'])->name('process.categories');
Route::get('/categories', [PreferencesController::class, 'showCategories'])->name('categories');
Route::post('/save-preferences', [PreferencesController::class, 'savePreferences'])->name('save.preferences');
    Route::get('/thankyou', [PreferencesController::class, 'showThankYou'])->name('thankyou');

// Recommandations
Route::get('/recommendations', [CategorieController::class, 'recommendations'])->name('recommendations');
    // Dashboard
    Route::get('/home', [AuthController::class, 'home'])->name('home');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Redirection par défaut
Route::redirect('/', '/login');


Route::get('/movies', [CategorieController::class, 'afficherMovies'])->name('movies.index');
Route::get('/series', [CategorieController::class, 'afficherSeries'])->name('series.index');
Route::get('/games', [CategorieController::class, 'afficherGames'])->name('games.index');
Route::get('/anime', [CategorieController::class, 'afficherAnime'])->name('anime.index');
Route::get('/manga', [CategorieController::class, 'afficherManga'])->name('manga.index');
Route::get('/music', [CategorieController::class, 'afficherMusic'])->name('music.index');
Route::get('/documentaries', [CategorieController::class, 'afficherDocumentaries'])->name('documentaries.index');
Route::get('/books', [CategorieController::class, 'afficherBooks'])->name('books.index');

Route::get('/movies/{id}', [CategorieController::class, 'showMovieDetail'])->name('movies.detail');
Route::get('/series/{id}', [CategorieController::class, 'showSerieDetail'])->name('series.detail');
Route::get('/games/{id}', [CategorieController::class, 'showGameDetail'])->name('games.detail');
Route::get('/anime/{id}', [CategorieController::class, 'showAnimeDetail'])->name('anime.detail');
Route::get('/manga/{id}', [CategorieController::class, 'showMangaDetail'])->name('manga.detail');
Route::get('/music/{id}', [CategorieController::class, 'showMusicDetail'])->name('music.detail');
Route::get('/documentaries/{id}', [CategorieController::class, 'showDocumentaryDetail'])->name('documentaries.detail');
Route::get('/books/{id}', [CategorieController::class, 'showBookDetail'])->name('books.detail');



Route::get('/', [CategorieController::class, 'home'])->name('home');
Route::get('/books/{id}', [CategorieController::class, 'showBookDetail'])->name('books.detail');
Route::get('/movies/{id}', [CategorieController::class, 'showMovieDetail'])->name('movies.detail');
Route::get('/music/{id}', [CategorieController::class, 'showMusicDetail'])->name('music.detail');

Route::get('/recommendations', [CategorieController::class, 'filteredRecommendations'])->name('filtered.recommendations');