@extends('layouts.app')

@section('title', 'Movies')

@section('styles')
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Grid de cartes de films -->
    <div class="movies-grid">
        @foreach($movies as $movie)
        <div class="movie-card" onclick="window.location.href='{{ route('movies.detail', $movie['id']) }}'">
            <div class="movie-poster">
                <img src="{{ $movie['image'] }}" alt="{{ $movie['title'] }}">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">{{ $movie['title'] }}</h3>
                <div class="movie-meta">
                    <span>{{ $movie['year'] }}</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> {{ $movie['rating'] }}</span>
                </div>
                <div class="movie-genres">
                    @foreach($movie['genres'] as $genre)
                        <span class="genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection

@section('modals')
    @foreach($movies as $movie)
    <div id="movie-{{ $movie['id'] }}" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-flex-container">
                <div class="modal-poster-container">
                    <img src="{{ $movie['image'] }}" alt="{{ $movie['title'] }}" class="modal-poster">
                </div>
                <div class="modal-details">
                    <h2 class="modal-title">{{ $movie['title'] }}</h2>
                    <div class="modal-meta">
                        <span><i class="fas fa-calendar-alt"></i> {{ $movie['year'] }}</span>
                        <span class="modal-rating"><i class="fas fa-star"></i> {{ $movie['rating'] }}/10</span>
                    </div>
                    <div class="modal-genres">
                        @foreach($movie['genres'] as $genre)
                            <span class="genre-tag">{{ $genre }}</span>
                        @endforeach
                        <span class="vibe-tag">{{ $movie['vibe'] }}</span>
                    </div>
                    <p class="modal-description">
                        {{ $movie['description'] }}
                    </p>
                    <div class="modal-annotation">
                        <strong>Annotation :</strong>
                        <p>Ce film est recommandé pour son scénario captivant et ses performances d'acteurs exceptionnelles.</p>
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