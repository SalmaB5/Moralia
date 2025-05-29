@extends('layouts.app')

@section('title', 'Series')

@section('styles')
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Grid de cartes de films -->
    <div class="movies-grid">
        @foreach($series as $serie)
        <div class="movie-card" onclick="window.location.href='{{ route('series.detail', $serie['id']) }}'">
            <div class="movie-poster">
                <img src="{{ $serie['image'] }}" alt="{{ $serie['title'] }}">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">{{ $serie['title'] }}</h3>
                <div class="movie-meta">
                    <span>{{ $serie['year'] }}</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> {{ $serie['rating'] }}</span>
                </div>
                <div class="movie-genres">
                    @foreach($serie['genres'] as $genre)
                        <span class="genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection

@section('modals')
    @foreach($series as $serie)
    <div id="serie-{{ $serie['id'] }}" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-flex-container">
                <div class="modal-poster-container">
                    <img src="{{ $serie['image'] }}" alt="{{ $serie['title'] }}" class="modal-poster">
                </div>
                <div class="modal-details">
                    <h2 class="modal-title">{{ $serie['title'] }}</h2>
                    <div class="modal-meta">
                        <span><i class="fas fa-calendar-alt"></i> {{ $serie['year'] }}</span>
                        <span class="modal-rating"><i class="fas fa-star"></i> {{ $serie['rating'] }}/10</span>
                    </div>
                    <div class="modal-genres">
                        @foreach($serie['genres'] as $genre)
                            <span class="genre-tag">{{ $genre }}</span>
                        @endforeach
                        <span class="vibe-tag">{{ $serie['vibe'] }}</span>
                    </div>
                    <p class="modal-description">
                        {{ $serie['description'] }}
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