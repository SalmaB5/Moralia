<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Moralia')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="#"><img src="{{ asset('images/Untitled design (2).png') }}" alt="Logo Moralia" width="47"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{route('home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('movies.*')) active @endif" href="{{route('movies.index')}}">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('music.*')) active @endif" href="{{route('music.index')}}">Music</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('books.*')) active @endif" href="{{route('books.index')}}">Books</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('series.*')) active @endif" href="{{route('series.index')}}">Series</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('anime.*')) active @endif" href="{{route('anime.index')}}">Anime</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('documentaries.*')) active @endif" href="{{route('documentaries.index')}}">documentaries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('manga.*')) active @endif" href="{{route('manga.index')}}">Manga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('games.*')) active @endif" href="{{route('games.index')}}">Games</a>
                    </li>
                </ul>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link sign-in">Log out</button>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Contenu principal -->
    <main class="container my-4">
        @yield('content')
    </main>

    <!-- Modals -->
    @stack('modals')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonctions pour gérer les modals
        function openModal(movieId) {
            document.getElementById(movieId).style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.style.display = 'none';
            });
            document.body.style.overflow = 'auto';
        }
        
        // Fermer le modal en cliquant à l'extérieur
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>