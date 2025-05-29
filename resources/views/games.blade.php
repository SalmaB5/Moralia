@extends('layouts.app')

@section('title', 'Games')

@section('styles')
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Grid de cartes de films -->
    <div class="movies-grid">
        @foreach($games as $game)
        <div class="movie-card" onclick="window.location.href='{{ route('games.detail', $game['id']) }}'">
            <div class="movie-poster">
                <img src="{{ $game['image'] }}" alt="{{ $game['title'] }}">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">{{ $game['title'] }}</h3>
                <div class="movie-meta">
                    <span>{{ $game['year'] }}</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> {{ $game['rating'] }}</span>
                </div>
                <div class="movie-genres">
                    @foreach($game['genres'] as $genre)
                        <span class="genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection

@section('modals')
    @foreach($games as $game)
    <div id="game-{{ $game['id'] }}" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-flex-container">
                <div class="modal-poster-container">
                    <img src="{{ $game['image'] }}" alt="{{ $game['title'] }}" class="modal-poster">
                </div>
                <div class="modal-details">
                    <h2 class="modal-title">{{ $game['title'] }}</h2>
                    <div class="modal-meta">
                        <span><i class="fas fa-calendar-alt"></i> {{ $game['year'] }}</span>
                        <span class="modal-rating"><i class="fas fa-star"></i> {{ $game['rating'] }}/10</span>
                    </div>
                    <div class="modal-genres">
                        @foreach($game['genres'] as $genre)
                            <span class="genre-tag">{{ $genre }}</span>
                        @endforeach
                        <span class="vibe-tag">{{ $game['vibe'] }}</span>
                    </div>
                    <p class="modal-description">
                        {{ $game['description'] }}
                    </p>
                    <div class="modal-annotation">
                        <strong>Annotation :</strong>
                        <p>Ce jeu est recommandé pour son gameplay captivant et ses graphismes exceptionnels.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- Vous pouvez ajouter une vidéo YouTube si disponible -->
                <!-- <iframe width="100%" height="450" src="..." frameborder="0" allowfullscreen></iframe> -->
            </div>
        </div>
    </div>
    @endforeach
@endsection