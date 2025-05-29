@extends('layouts.app')

@section('title', 'Music')

@section('styles')
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Grid de cartes de films -->
    <div class="movies-grid">
        @foreach($music as $musicItem)
        <div class="movie-card" onclick="window.location.href='{{ route('music.detail', $musicItem['id']) }}'">
            <div class="movie-poster">
                <img src="{{ $musicItem['image'] }}" alt="{{ $musicItem['title'] }}">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">{{ $musicItem['title'] }}</h3>
                <div class="movie-meta">
                    <span>{{ $musicItem['year'] }}</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> {{ $musicItem['rating'] }}</span>
                </div>
                <div class="movie-genres">
                    @foreach($musicItem['genres'] as $genre)
                        <span class="genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection

@section('modals')
    @foreach($music as $musicItem)
    <div id="musicItem-{{ $musicItem['id'] }}" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-flex-container">
                <div class="modal-poster-container">
                    <img src="{{ $musicItem['image'] }}" alt="{{ $musicItem['title'] }}" class="modal-poster">
                </div>
                <div class="modal-details">
                    <h2 class="modal-title">{{ $musicItem['title'] }}</h2>
                    <div class="modal-meta">
                        <span><i class="fas fa-calendar-alt"></i> {{ $musicItem['year'] }}</span>
                        <span class="modal-rating"><i class="fas fa-star"></i> {{ $musicItem['rating'] }}/10</span>
                    </div>
                    <div class="modal-genres">
                        @foreach($musicItem['genres'] as $genre)
                            <span class="genre-tag">{{ $genre }}</span>
                        @endforeach
                        <span class="vibe-tag">{{ $musicItem['vibe'] }}</span>
                    </div>
                    <p class="modal-description">
                        {{ $musicItem['description'] }}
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