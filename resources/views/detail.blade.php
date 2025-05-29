<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item['title'] }} - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/detail.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Montserrat', sans-serif;
        }
        .navbar {
            background-color: #000 !important;
        }
        .film-poster img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .film-info {
            padding: 20px;
        }
        .film-info h1 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 20px;
            color: #333;
        }
        .meta-info {
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .meta-info span {
            color: #666;
        }
        .rating {
            color: #FFD700;
            font-weight: bold;
        }
        .trailer-container {
            margin-top: 30px;
        }
        .trailer-container iframe {
            width: 100%;
            height: 450px;
            border-radius: 10px;
        }
        .badge {
            margin-right: 5px;
            margin-bottom: 5px;
            font-weight: normal;
        }
        .bg-purple {
            background-color: rgba(176, 117, 194, 0.2);
            color: #6f42c1;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('images/Untitled design (2).png') }}" alt="Logo Moralia" width="47"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('movies.index') }}">Movies</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('music.index') }}">Music</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('series.index') }}">Series</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('anime.index') }}">Anime</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('documentaries.index') }}">documentaries</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('manga.index') }}">Manga</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('games.index') }}">Games</a></li>
                </ul>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link sign-in">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>
    
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4">
                <div class="film-poster">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }} Poster">
                </div>
            </div>
            <div class="col-md-8">
                <div class="film-info">
                    <h1>{{ $item['title'] }}</h1>
                    
                    <div class="meta-info">
                        <span><i class="fas fa-calendar-alt"></i> {{ $item['year'] }}</span>
                        <span class="rating"><i class="fas fa-star"></i> {{ $item['rating'] }}/10</span>
                        @if(isset($item['duration']))
                            <span><i class="fas fa-clock"></i> {{ $item['duration'] }}</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        @foreach($item['genres'] as $genre)
                            <span class="badge bg-secondary">{{ $genre }}</span>
                        @endforeach
                        <span class="badge bg-purple">{{ $item['vibe'] }}</span>
                    </div>
                    
                    <p class="lead">{{ $item['description'] }}</p>
                    
                    @if($type === 'book' && isset($item['author']))
                        <p><strong>Author:</strong> {{ $item['author'] }}</p>
                    @endif
                    
                    @if($type === 'music' && isset($item['artist']))
                        <p><strong>Artist:</strong> {{ $item['artist'] }}</p>
                    @endif
                    
                    <div class="annotation mt-4 p-3 bg-light rounded">
                        <h5>Annotation:</h5>
                        <p>
                            @switch($type)
                                @case('movie')
                                    This movie is recommended for its captivating storyline and exceptional acting performances.
                                    @break
                                @case('serie')
                                    This series is recommended for its deep character development and intriguing plot.
                                    @break
                                @case('game')
                                    This game is recommended for its engaging gameplay and stunning graphics.
                                    @break
                                @case('anime')
                                    This anime is recommended for its beautiful animation and compelling story.
                                    @break
                                @case('manga')
                                    This manga is recommended for its unique art style and deep narrative.
                                    @break
                                @case('music')
                                    This music is recommended for its innovative composition and emotional depth.
                                    @break
                                @case('documentaire')
                                    This documentary is recommended for its insightful perspective and thorough research.
                                    @break
                                @case('book')
                                    This book is recommended for its beautiful prose and thought-provoking themes.
                                    @break
                            @endswitch
                        </p>
                    </div>
                    
                    @if(isset($item['trailer']))
                    <div class="trailer-container mt-4">
                        <iframe src="{{ $item['trailer'] }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>