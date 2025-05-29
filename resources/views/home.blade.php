@extends('layouts.app')

@section('title', 'Moralia')
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

@section('content')
    <!-- Hero Section -->
    <header class="hero">
        <div class="overlay">
            <div class="container text-center">
                <h1 class="title">MORALIA</h1>
                <p class="subtitle">Happy, Sad, or Somewhere In Between?<br><strong>We've Got You Covered!</strong></p>
            </div>
        </div>
    </header>
    
    <!-- Vibe Section with custom carousel -->
    <section class="vibe-section text-center">
        <h2 class="vibe-title">CHOOSE YOUR VIBE</h2>
        
        <div class="vibe-carousel">
            <button class="vibe-carousel-control vibe-carousel-prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="vibe-carousel-inner">
                <div class="vibe-carousel-track">
                    <!-- Card 1 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card emotional">
                            <img src="{{ asset('images/8a9a777c613ef0483c84e017d1b3110f.jpg') }}" alt="Emotional" class="img-fluid">
                            <h3>Emotional</h3>
                        </div>
                    </div>
                    
                    <!-- Card 2 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card Intense">
                            <img src="{{ asset('images/ef2ce5a1b0b1bb066d389d50e3f841c0.jpg') }}" alt="Intense" class="img-fluid">
                            <h3>Intense</h3>
                        </div>
                    </div>
                    
                    <!-- Card 3 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card Epic">
                            <img src="{{ asset('images/1cd7bd8c1e2ce27ad42e731b1ac1913b.jpg') }}" alt="Epic" class="img-fluid">
                            <h3>Epic</h3>
                        </div>
                    </div>
                    
                    <!-- Card 4 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card Wholesome">
                            <img src="{{ asset('images/la-la-land.jpg') }}" alt="Wholesome" class="img-fluid">
                            <h3>Wholesome</h3>
                        </div>
                    </div>
                    
                    <!-- Card 5 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card Dark">
                            <img src="{{ asset('images/happy-new-year.jpg') }}" alt="Dark" class="img-fluid">
                            <h3>Dark</h3>
                        </div>
                    </div>
                    
                    <!-- Card 6 -->
                    <div class="vibe-carousel-item">
                        <div class="vibe-card Fun">
                            <img src="{{ asset('images/home-alone.jpg') }}" alt="Fun" class="img-fluid">
                            <h3>Fun</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="vibe-carousel-control vibe-carousel-next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>
    
    <!-- Discover Your Mood Section -->
    <section class="discover-section text-center">
        <div class="container">
            <h2 class="discover-title">DISCOVER YOUR MOOD</h2>
            <div class="category-buttons">
                <button class="category-btn active" data-target="movies-content">MOVIES</button>
                <button class="category-btn" data-target="music-content">MUSIC</button>
                <button class="category-btn" data-target="books-content">BOOKS</button>
            </div>
            
            <!-- Movies Content -->
            <div id="movies-content" class="content-section active">
                @foreach($moviesByVibe as $vibe => $movies)
                <section class="happy-vibes-row">
                    <div class="vibes-text">
                        <h2>{{ strtoupper($vibe) }} <span>VIBES</span></h2>
                        <p class="drag-to-next">DRAG TO NEXT →</p>
                    </div>
                    <div class="vibes-images">
                        @foreach($movies as $movie)
                        <img src="{{ $movie['image'] }}" alt="{{ $movie['title'] }}" onclick="window.location.href='{{ route('movies.detail', $movie['id']) }}'">
                        @endforeach
                    </div>
                </section>
                @endforeach
            </div>
            
            <!-- Music Content -->
            <div id="music-content" class="content-section">
                @foreach($musicByVibe as $vibe => $tracks)
                <section class="happy-vibes-row">
                    <div class="vibes-text">
                        <h2>{{ strtoupper($vibe) }} <span>VIBES</span></h2>
                        <p class="drag-to-next">DRAG TO NEXT →</p>
                    </div>
                    <div class="vibes-images">
                        @foreach($tracks as $track)
                        <img src="{{ $track['image'] }}" alt="{{ $track['title'] }}" onclick="window.location.href='{{ route('music.detail', $track['id']) }}'">
                        @endforeach
                    </div>
                </section>
                @endforeach
            </div>
            
            <!-- Books Content -->
            <div id="books-content" class="content-section">
                @foreach($booksByVibe as $vibe => $books)
                <section class="happy-vibes-row">
                    <div class="vibes-text">
                        <h2>{{ strtoupper($vibe) }} <span>VIBES</span></h2>
                        <p class="drag-to-next">DRAG TO NEXT →</p>
                    </div>
                    <div class="vibes-images">
                        @foreach($books as $book)
                        <img src="{{ $book['image'] }}" alt="{{ $book['title'] }}" onclick="window.location.href='{{ route('books.detail', $book['id']) }}'">
                        @endforeach
                    </div>
                </section>
                @endforeach
            </div>
        </div>
    </section>
    
    <footer class="footer">
        <div class="footer-content">
            &copy; 2025 Moralia. Tous droits réservés.
        </div>
    </footer>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Vibe Carousel Script
            const carouselInner = document.querySelector('.vibe-carousel-inner');
            const carouselTrack = document.querySelector('.vibe-carousel-track');
            const prevBtn = document.querySelector('.vibe-carousel-prev');
            const nextBtn = document.querySelector('.vibe-carousel-next');
            const cardWidth = document.querySelector('.vibe-carousel-item').offsetWidth;
            const gap = 25;
            
            // Calculate scroll amount (3 cards at a time)
            const scrollAmount = (cardWidth + gap) * 3;
            
            prevBtn.addEventListener('click', function() {
                carouselInner.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            });
            
            nextBtn.addEventListener('click', function() {
                carouselInner.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });
            
            // Hide/show arrows based on scroll position
            carouselInner.addEventListener('scroll', function() {
                prevBtn.style.display = carouselInner.scrollLeft <= 0 ? 'none' : 'flex';
                nextBtn.style.display = carouselInner.scrollLeft >= (carouselTrack.scrollWidth - carouselInner.offsetWidth) ? 'none' : 'flex';
            });
            
            // Initialize arrows
            prevBtn.style.display = 'none';
            if (carouselTrack.scrollWidth <= carouselInner.offsetWidth) {
                nextBtn.style.display = 'none';
            }
            
            // Enable touch scrolling
            let isDown = false;
            let startX;
            let scrollLeft;
            
            carouselInner.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - carouselInner.offsetLeft;
                scrollLeft = carouselInner.scrollLeft;
                carouselInner.style.cursor = 'grabbing';
                carouselInner.style.scrollBehavior = 'auto';
            });
            
            carouselInner.addEventListener('mouseleave', () => {
                isDown = false;
                carouselInner.style.cursor = 'grab';
                carouselInner.style.scrollBehavior = 'smooth';
            });
            
            carouselInner.addEventListener('mouseup', () => {
                isDown = false;
                carouselInner.style.cursor = 'grab';
                carouselInner.style.scrollBehavior = 'smooth';
            });
            
            carouselInner.addEventListener('mousemove', (e) => {
                if(!isDown) return;
                e.preventDefault();
                const x = e.pageX - carouselInner.offsetLeft;
                const walk = (x - startX) * 2;
                carouselInner.scrollLeft = scrollLeft - walk;
            });

            // Category buttons functionality
            const categoryButtons = document.querySelectorAll('.category-btn');
            
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Hide all content sections
                    document.querySelectorAll('.content-section').forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show the targeted content section
                    const targetId = this.getAttribute('data-target');
                    document.getElementById(targetId).classList.add('active');
                });
            });

            // Make the image rows scrollable with mouse drag
            const imageRows = document.querySelectorAll('.vibes-images');
            
            imageRows.forEach(row => {
                let isDragging = false;
                let startX;
                let scrollLeft;
                
                row.addEventListener('mousedown', (e) => {
                    isDragging = true;
                    startX = e.pageX - row.offsetLeft;
                    scrollLeft = row.scrollLeft;
                    row.style.cursor = 'grabbing';
                });
                
                row.addEventListener('mouseleave', () => {
                    isDragging = false;
                    row.style.cursor = 'grab';
                });
                
                row.addEventListener('mouseup', () => {
                    isDragging = false;
                    row.style.cursor = 'grab';
                });
                
                row.addEventListener('mousemove', (e) => {
                    if(!isDragging) return;
                    e.preventDefault();
                    const x = e.pageX - row.offsetLeft;
                    const walk = (x - startX) * 2;
                    row.scrollLeft = scrollLeft - walk;
                });
            });
        });
    </script>
    @endpush
@endsection