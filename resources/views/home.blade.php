@extends('layouts.app')

@section('title', 'Moralia')
@section('styles')
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
@endsection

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
    
    <!-- Vibe Section -->
    <section class="vibe-section text-center">
        <h2 class="vibe-title">CHOOSE YOUR VIBE</h2>
        
        <div class="vibe-carousel">
            <button class="vibe-carousel-control vibe-carousel-prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="vibe-carousel-inner">
                <div class="vibe-carousel-track">
                    @if($userPreferences)
                        @foreach($userPreferences->selected_vibes as $vibe)
                            <div class="vibe-carousel-item">
                                <div class="vibe-card {{ $vibe }}">
                                    <img src="{{ asset('images/vibes/' . $vibe . '.jpg') }}" alt="{{ ucfirst($vibe) }}" class="img-fluid">
                                    <h3>{{ ucfirst($vibe) }}</h3>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @foreach(['emotional', 'intense', 'epic', 'wholesome', 'dark', 'fun'] as $vibe)
                            <div class="vibe-carousel-item">
                                <div class="vibe-card {{ $vibe }}">
                                    <img src="{{ asset('images/vibes/' . $vibe . '.jpg') }}" alt="{{ ucfirst($vibe) }}" class="img-fluid">
                                    <h3>{{ ucfirst($vibe) }}</h3>
                                </div>
                            </div>
                        @endforeach
                    @endif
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
            
            @if($userPreferences)
                @foreach($contentByVibe as $vibe => $items)
                    @if(count($items) > 0)
                        <section class="happy-vibes-row">
                            <div class="vibes-text">
                                <h2>{{ strtoupper($vibe) }} <span>VIBES</span></h2>
                                <p class="drag-to-next">DRAG TO NEXT →</p>
                            </div>
                            <div class="vibes-images">
                                @foreach($items as $item)
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" 
                                         onclick="window.location.href='{{ route($item['type'] . '.detail', $item['id']) }}'">
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            @else
                <p>Please set your preferences to get personalized recommendations</p>
                <a href="{{ route('preferences') }}" class="btn btn-primary">Set Preferences</a>
            @endif
        </div>
    </section>
    
    <footer class="footer">
        <div class="footer-content">
            &copy; 2025 Moralia. Tous droits réservés.
        </div>
    </footer>
@endsection

@section('scripts')
    <script>
        // Carousel functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carouselInner = document.querySelector('.vibe-carousel-inner');
            const carouselTrack = document.querySelector('.vibe-carousel-track');
            const prevBtn = document.querySelector('.vibe-carousel-prev');
            const nextBtn = document.querySelector('.vibe-carousel-next');
            
            if (carouselInner && carouselTrack) {
                const cardWidth = document.querySelector('.vibe-carousel-item').offsetWidth;
                const gap = 25;
                const scrollAmount = (cardWidth + gap) * 3;
                
                prevBtn.addEventListener('click', function() {
                    carouselInner.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                });
                
                nextBtn.addEventListener('click', function() {
                    carouselInner.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                });
                
                carouselInner.addEventListener('scroll', function() {
                    prevBtn.style.display = carouselInner.scrollLeft <= 0 ? 'none' : 'flex';
                    nextBtn.style.display = carouselInner.scrollLeft >= (carouselTrack.scrollWidth - carouselInner.offsetWidth) ? 'none' : 'flex';
                });
                
                prevBtn.style.display = 'none';
                if (carouselTrack.scrollWidth <= carouselInner.offsetWidth) {
                    nextBtn.style.display = 'none';
                }
            }
            
            // Make image rows draggable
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
@endsection