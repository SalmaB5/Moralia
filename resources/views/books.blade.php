@extends('layouts.app')

@section('title', 'Books')

@section('styles')
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Grid de cartes de livres -->
    <div class="movies-grid">
        @foreach($books as $book)
        <div class="movie-card" onclick="window.location.href='{{ route('books.detail', $book['id']) }}'">
            <div class="movie-poster">
                <img src="{{ $book['image'] }}" alt="{{ $book['title'] }}">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">{{ $book['title'] }}</h3>
                <div class="movie-meta">
                    <span>{{ $book['year'] }}</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> {{ $book['rating'] }}</span>
                </div>
                <div class="movie-genres">
                    @foreach($book['genres'] as $genre)
                        <span class="genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection

@section('modals')
    @foreach($books as $book)
    <div id="book-{{ $book['id'] }}" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-flex-container">
                <div class="modal-poster-container">
                    <img src="{{ $book['image'] }}" alt="{{ $book['title'] }}" class="modal-poster">
                </div>
                <div class="modal-details">
                    <h2 class="modal-title">{{ $book['title'] }}</h2>
                    <div class="modal-meta">
                        <span><i class="fas fa-calendar-alt"></i> {{ $book['year'] }}</span>
                        <span class="modal-rating"><i class="fas fa-star"></i> {{ $book['rating'] }}/10</span>
                    </div>
                    <div class="modal-genres">
                        @foreach($book['genres'] as $genre)
                            <span class="genre-tag">{{ $genre }}</span>
                        @endforeach
                        <span class="vibe-tag">{{ $book['vibe'] }}</span>
                    </div>
                    <p class="modal-description">
                        {{ $book['description'] }}
                    </p>
                    @if(isset($book['author']))
                        <p class="modal-author">Auteur: {{ $book['author'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endsection