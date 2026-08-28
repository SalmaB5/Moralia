<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moralia | Refine Your Preferences</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link href="{{ asset('css/categories.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="hero-side">
            <div>
                <div class="logo">MORALIA</div>
                <div class="tagline">"Hidden truths rise where emotions dare"</div>
            </div>
            
            <div class="hero-text">
                <h2>Refine your tastes</h2>
                <p>Select your favorite genres in each category for ultra-personalized recommendations.</p>
            </div>
        </div>
        
        <div class="form-side">
            <div class="progress-container">
                <span class="progress-text">Step 2 of 2</span>
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>
            </div>
            
            <h1>Your Preferences</h1>
            <p class="subtitle">Select at least 3 genres per category and your preferred vibes</p>
            
            <form method="POST" action="{{ route('save.preferences') }}" id="categoriesForm">
                @csrf
                <input type="hidden" name="selected_categories" value="{{ json_encode($selectedCategories) }}">
                
                <!-- Vibes Selection -->
              
                
                <!-- Genres Selection -->
                <div class="category-tabs">
                    @foreach($selectedCategories as $category)
                        <div class="category-tab {{ $loop->first ? 'active' : '' }}" data-tab="{{ $category }}">
                            @switch($category)
                                @case('anime') Anime @break
                                @case('manga') Manga @break
                                @case('movies') Movies @break
                                @case('series') TV Shows @break
                                @case('games') Games @break
                                @case('music') Music @break
                                @case('documentaries') Documentaries @break
                                @case('books') Books @break
                            @endswitch
                        </div>
                    @endforeach
                </div>
                
                @foreach($selectedCategories as $category)
                    <div class="category-content {{ $loop->first ? 'active' : '' }}" id="{{ $category }}-content">
                        <div class="genre-grid">
                            @foreach($genres[$category] as $genre)
                                <div class="genre-card">
                                    <img src="{{ $genre['image'] }}" alt="{{ $genre['name'] }}" class="genre-image">
                                    <div class="genre-overlay"></div>
                                    <span class="genre-name">{{ $genre['name'] }}</span>
                                    <input type="checkbox" name="genres[{{ $category }}][]" value="{{ $genre['id'] }}" hidden>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                
                <div class="actions">
                    <a href="{{ route('preferences') }}" class="back-btn">Back</a>
                    <button type="submit" class="continue-btn">Finish & See Recommendations</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switching
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                document.querySelectorAll('.category-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                const tabId = this.getAttribute('data-tab');
                document.getElementById(`${tabId}-content`).classList.add('active');
            });
        });
        
        // Genre and Vibe selection
        document.querySelectorAll('.genre-card, .vibe-option').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.toggle('selected');
                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                }
                
                // Animation
                this.style.transform = 'scale(0.97)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Form validation
        document.getElementById('categoriesForm').addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessage = '';
            
            // Validate vibes
            const selectedVibes = document.querySelectorAll('.vibe-option.selected');
            if (selectedVibes.length < 1) {
                isValid = false;
                errorMessage += "- Select at least 1 vibe\n";
            }
            
            // Validate genres
            const tabs = document.querySelectorAll('.category-tab');
            tabs.forEach(tab => {
                const category = tab.getAttribute('data-tab');
                const selectedGenres = document.querySelectorAll(`#${category}-content .genre-card.selected`);
                
                if (selectedGenres.length < 3) {
                    isValid = false;
                    tab.style.border = '2px solid red';
                    const categoryName = tab.textContent.trim();
                    errorMessage += `- ${categoryName}: Select at least 3 genres\n`;
                } else {
                    tab.style.border = '';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please correct the following errors:\n\n' + errorMessage);
            }
        });
    </script>
</body>
</html>