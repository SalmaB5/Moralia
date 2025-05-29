<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommandations Films | Moralia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="{{ asset('css/recommandations.css') }}" rel="stylesheet">
 
</head>
<body>
    <!-- Nouvelle Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="#"><img src="images/Untitled design (2).png" alt="Logo Moralia" width="47"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
               <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Movies</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Music</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Series</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Anime</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Documentaires</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Manga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Games</a></li>
                </ul>
                        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link sign-in">Déconnexion</button>
        </form>
            </div>
        </div>
    </nav>
    
    <!-- Grid de cartes de films -->
    <div class="movies-grid">
        <!-- Film 1 -->
        <div class="movie-card" onclick="openModal('inception')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg" alt="Inception">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">Inception</h3>
                <div class="movie-meta">
                    <span>2010 • 2h28</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 8.8</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Science-fiction</span>
                    <span class="genre-tag">Action</span>
                    <span class="genre-tag">Thriller</span>
                </div>
            </div>
        </div>
        
        <!-- Film 2 -->
        <div class="movie-card" onclick="openModal('godfather')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BM2MyNjYxNmUtYTAwNi00MTYxLWJmNWYtYzZlODY3ZTk3OTFlXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_.jpg" alt="Le Parrain">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">Le Parrain</h3>
                <div class="movie-meta">
                    <span>1972 • 2h55</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 9.2</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Crime</span>
                    <span class="genre-tag">Drame</span>
                </div>
            </div>
        </div>
        
        <!-- Film 3 -->
        <div class="movie-card" onclick="openModal('forrest')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BNWIwODRlZTUtY2U3ZS00Yzg1LWJhNzYtMmZiYmEyNmU1NjMzXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_.jpg" alt="Forrest Gump">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">Forrest Gump</h3>
                <div class="movie-meta">
                    <span>1994 • 2h22</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 8.8</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Drame</span>
                    <span class="genre-tag">Romance</span>
                </div>
            </div>
        </div>
        
        <!-- Film 4 -->
        <div class="movie-card" onclick="openModal('darkknight')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_.jpg" alt="The Dark Knight">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">The Dark Knight</h3>
                <div class="movie-meta">
                    <span>2008 • 2h32</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 9.0</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Action</span>
                    <span class="genre-tag">Crime</span>
                    <span class="genre-tag">Drame</span>
                </div>
            </div>
        </div>
        
        <!-- Film 5 -->
        <div class="movie-card" onclick="openModal('pulpfiction')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BNGNhMDIzZTUtNTBlZi00MTRlLWFjM2ItYzViMjE3YzI5MjljXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_.jpg" alt="Pulp Fiction">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">Pulp Fiction</h3>
                <div class="movie-meta">
                    <span>1994 • 2h34</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 8.9</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Crime</span>
                    <span class="genre-tag">Drame</span>
                </div>
            </div>
        </div>
        
        <!-- Film 6 -->
        <div class="movie-card" onclick="openModal('fightclub')">
            <div class="movie-poster">
                <img src="https://m.media-amazon.com/images/M/MV5BMmEzNTkxYjQtZTc0MC00YTVjLTg5ZTEtZWMwOWVlYzY0NWIwXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_.jpg" alt="Fight Club">
            </div>
            <div class="movie-info">
                <h3 class="movie-title">Fight Club</h3>
                <div class="movie-meta">
                    <span>1999 • 2h19</span>
                    <span class="movie-rating"><i class="fas fa-star"></i> 8.8</span>
                </div>
                <div class="movie-genres">
                    <span class="genre-tag">Drame</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modals pour chaque film -->
    <div id="inception" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div style="display: flex; flex-direction: column; @media (min-width: 992px) { flex-direction: row; }">
                <div style="width: 100%; @media (min-width: 992px) { width: 300px; flex-shrink: 0; }">
                    <img src="https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg" alt="Inception" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 30px; flex: 1;">
                    <h2 style="font-family: 'Playfair Display'; margin-bottom: 15px; color: var(--light);">Inception</h2>
                    <div style="display: flex; gap: 20px; margin-bottom: 15px; flex-wrap: wrap;">
                        <span><i class="fas fa-calendar-alt"></i> 2010</span>
                        <span><i class="fas fa-clock"></i> 2h 28min</span>
                        <span style="color: #FFD700;"><i class="fas fa-star"></i> 8.8/10</span>
                    </div>
                    <div style="margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 10px;">
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Science-fiction</span>
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Action</span>
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Thriller</span>
                    </div>
                    <p style="margin-bottom: 20px; line-height: 1.7; color: var(--gray);">
                        Dom Cobb est un voleur expérimenté dans l'art périlleux de l'extraction : sa spécialité consiste à s'approprier les secrets les plus précieux d'un individu, enfouis au plus profond de son subconscient, pendant qu'il rêve et que son esprit est particulièrement vulnérable. Très recherché pour ses talents dans l'univers trouble de l'espionnage industriel, Cobb est aussi un fugitif traqué dans le monde entier. Mais une ultime mission pourrait lui permettre de retrouver sa vie d'avant.
                    </p>
                    <div style="background: rgba(176, 117, 194, 0.1); padding: 15px; border-radius: 8px; border-left: 3px solid var(--secondary);">
                        <strong style="color: var(--secondary);">Annotation :</strong>
                        <p style="margin-top: 5px; color: var(--light);">Il est dans le top 5 car l'histoire est une des plus originales et super bien trouvée par le maître Nolan qui nous sort une histoire à couper le souffle.</p>
                    </div>
                </div>
            </div>
            <div style="padding: 0 30px 30px;">
                <iframe width="100%" height="450" src="https://www.youtube.com/embed/YoHD9XEInc0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 8px;"></iframe>
            </div>
        </div>
    </div>
    
    <div id="godfather" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div style="display: flex; flex-direction: column; @media (min-width: 992px) { flex-direction: row; }">
                <div style="width: 100%; @media (min-width: 992px) { width: 300px; flex-shrink: 0; }">
                    <img src="https://m.media-amazon.com/images/M/MV5BM2MyNjYxNmUtYTAwNi00MTYxLWJmNWYtYzZlODY3ZTk3OTFlXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_.jpg" alt="Le Parrain" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 30px; flex: 1;">
                    <h2 style="font-family: 'Playfair Display'; margin-bottom: 15px; color: var(--light);">Le Parrain</h2>
                    <div style="display: flex; gap: 20px; margin-bottom: 15px; flex-wrap: wrap;">
                        <span><i class="fas fa-calendar-alt"></i> 1972</span>
                        <span><i class="fas fa-clock"></i> 2h 55min</span>
                        <span style="color: #FFD700;"><i class="fas fa-star"></i> 9.2/10</span>
                    </div>
                    <div style="margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 10px;">
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Crime</span>
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Drame</span>
                    </div>
                    <p style="margin-bottom: 20px; line-height: 1.7; color: var(--gray);">
                        En 1945, à New York, les Corleone sont une des cinq familles de la mafia. Don Vito Corleone, "parrain" de cette famille, marie sa fille à un bookmaker. Sollozzo, "parrain" de la famille Tattaglia, propose à Don Vito une association dans le trafic de drogue, mais celui-ci refuse. Sonny, un de ses fils, y est quant à lui favorable. Afin de traiter avec Sonny, Sollozzo tente de faire tuer Don Vito, mais celui-ci en réchappe. Michael, le frère cadet de Sonny, recherche alors les commanditaires de l'attentat et tue Sollozzo et le chef de la police, en représailles.
                    </p>
                    <div style="background: rgba(176, 117, 194, 0.1); padding: 15px; border-radius: 8px; border-left: 3px solid var(--secondary);">
                        <strong style="color: var(--secondary);">Annotation :</strong>
                        <p style="margin-top: 5px; color: var(--light);">Le film culte est dans le top 5 car le jeu de Marlon Brando est excellent avec une carrure que peu d'acteurs ont.</p>
                    </div>
                </div>
            </div>
            <div style="padding: 0 30px 30px;">
                <iframe width="100%" height="450" src="https://www.youtube.com/embed/sY1S34973zA" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 8px;"></iframe>
            </div>
        </div>
    </div>
    
    <div id="forrest" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-content">
            <div style="display: flex; flex-direction: column; @media (min-width: 992px) { flex-direction: row; }">
                <div style="width: 100%; @media (min-width: 992px) { width: 300px; flex-shrink: 0; }">
                    <img src="https://m.media-amazon.com/images/M/MV5BNWIwODRlZTUtY2U3ZS00Yzg1LWJhNzYtMmZiYmEyNmU1NjMzXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_.jpg" alt="Forrest Gump" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 30px; flex: 1;">
                    <h2 style="font-family: 'Playfair Display'; margin-bottom: 15px; color: var(--light);">Forrest Gump</h2>
                    <div style="display: flex; gap: 20px; margin-bottom: 15px; flex-wrap: wrap;">
                        <span><i class="fas fa-calendar-alt"></i> 1994</span>
                        <span><i class="fas fa-clock"></i> 2h 22min</span>
                        <span style="color: #FFD700;"><i class="fas fa-star"></i> 8.8/10</span>
                    </div>
                    <div style="margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 10px;">
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Drame</span>
                        <span style="background: rgba(176, 117, 194, 0.2); padding: 5px 10px; border-radius: 20px; color: var(--light);">Romance</span>
                    </div>
                    <p style="margin-bottom: 20px; line-height: 1.7; color: var(--gray);">
                        Quelques décennies d'histoire américaine, des années 1940 à la fin du XXème siècle, à travers le regard et l'étrange odyssée d'un homme simple et pur, Forrest Gump. Bien que souffrant d'un léger handicap mental, Forrest Gump va grâce à sa force de caractère vivre une vie extraordinaire. Il ne comprend pas toujours ce qui lui arrive, mais il reste pur, brave et sincère. Sans le savoir, il devient un héros américain et assiste aux plus grands événements de l'histoire des États-Unis.
                    </p>
                </div>
            </div>
            <div style="padding: 0 30px 30px;">
                <iframe width="100%" height="450" src="https://www.youtube.com/embed/bLvqoHBptjg" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 8px;"></iframe>
            </div>
        </div>
    </div>
    
    <!-- Modals pour les autres films (similaires) -->
    <div id="darkknight" class="modal">
        <!-- Contenu similaire pour The Dark Knight -->
    </div>
    
    <div id="pulpfiction" class="modal">
        <!-- Contenu similaire pour Pulp Fiction -->
    </div>
    
    <div id="fightclub" class="modal">
        <!-- Contenu similaire pour Fight Club -->
    </div>
    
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>