<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommandations | Moralia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Logo Moralia" width="47"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    @if($userPreferences)
                        @foreach($userPreferences->selected_categories as $category)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route($category) }}">
                                    {{ ucfirst($category) }}
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link sign-in">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Recommendations Grid -->
    <div class="container mt-5">
        <h2 class="mb-4">Your Personalized Recommendations</h2>
        
        @foreach($recommendations as $category => $items)
            @if(count($items) > 0)
                <div class="category-section mb-5">
                    <h3 class="category-title">{{ ucfirst($category) }}</h3>
                    <div class="movies-grid">
                        @foreach($items as $item)
                            <div class="movie-card" onclick="openModal('{{ $item['id'] }}')">
                                <div class="movie-poster">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                                </div>
                                <div class="movie-info">
                                    <h3 class="movie-title">{{ $item['title'] }}</h3>
                                    <div class="movie-meta">
                                        <span>{{ $item['year'] }}</span>
                                        <span class="movie-rating"><i class="fas fa-star"></i> {{ $item['rating'] }}</span>
                                    </div>
                                    <div class="movie-genres">
                                        @foreach($item['genres'] as $genre)
                                            <span class="genre-tag">{{ $genre }}</span>
                                        @endforeach
                                        <span class="vibe-tag">{{ $item['vibe'] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Modal Structure -->
    <div id="recommendationModal" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content" id="modalContent">
            <!-- Dynamic content will be loaded here -->
        </div>
    </div>

    <script>
        function openModal(itemId) {
            // Ici vous devrez implémenter la logique pour charger les détails de l'item
            // via une requête AJAX ou en préchargeant les données
            fetch(`/api/item/${itemId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = `
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="${data.image}" alt="${data.title}" class="img-fluid">
                                </div>
                                <div class="col-md-8">
                                    <h2>${data.title}</h2>
                                    <div class="meta-info">
                                        <span><i class="fas fa-calendar-alt"></i> ${data.year}</span>
                                        <span><i class="fas fa-star"></i> ${data.rating}</span>
                                        <span class="vibe-tag">${data.vibe}</span>
                                    </div>
                                    <div class="genres">
                                        ${data.genres.map(genre => `<span class="genre-tag">${genre}</span>`).join('')}
                                    </div>
                                    <p class="description">${data.description}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('recommendationModal').style.display = 'block';
                    document.body.style.overflow = 'hidden';
                });
        }

        function closeModal() {
            document.getElementById('recommendationModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('recommendationModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>