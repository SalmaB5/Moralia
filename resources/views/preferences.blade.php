<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moralia | Preference Selection</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <link href="{{ asset('css/preferences.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="hero-side">
            <div>
                <div class="logo">MORALIA</div>
                <div class="tagline">"Hidden truths rise where emotions dare"</div>
            </div>
            
            <div class="hero-text">
                <h2>Your Cultural Universe</h2>
                <p>Select what inspires you to create a unique experience tailored to your emotions.</p>
            </div>
        </div>
        
        <div class="form-side">
            <div class="progress-container">
                <span class="progress-text">Step 1 of 3</span>
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>
            </div>
            
            <h1>Your Preferences</h1>
            <p class="subtitle">Select 3 categories or more to begin</p>
            
            <form method="POST" action="{{ route('process.categories') }}" id="preferencesForm">
                @csrf
                <div class="preferences-grid">
                    <!-- Anime -->
                    <div class="preference-card" data-category="anime">
                        <img src="https://i.pinimg.com/736x/63/bf/f1/63bff15f6d65efd85d4dde7477d9704c.jpg" alt="Anime" class="preference-image">
                        <span class="preference-label">Anime World</span>
                        <input type="checkbox" name="categories[]" value="anime" hidden>
                    </div>
                    
                    <!-- Manga -->
                    <div class="preference-card" data-category="manga">
                        <img src="https://i.pinimg.com/736x/33/cf/aa/33cfaafb3f27676080355ef043cf7331.jpg" alt="Manga" class="preference-image">
                        <span class="preference-label">Manga Universe</span>
                        <input type="checkbox" name="categories[]" value="manga" hidden>
                    </div>
                    
                    <!-- Movies -->
                    <div class="preference-card" data-category="movies">
                        <img src="https://i.pinimg.com/736x/e5/68/56/e568565863fa74fba1bc617c9513de8a.jpg" alt="Movies" class="preference-image">
                        <span class="preference-label">Cinema</span>
                        <input type="checkbox" name="categories[]" value="movies" hidden>
                    </div>
                    
                    <!-- TV Series -->
                    <div class="preference-card" data-category="series">
                        <img src="https://i.pinimg.com/736x/82/98/6b/82986b750fd100030e52d79e56f3050f.jpg" alt="TV Series" class="preference-image">
                        <span class="preference-label">TV Series</span>
                        <input type="checkbox" name="categories[]" value="series" hidden>
                    </div>
                    
                    <!-- Games -->
                    <div class="preference-card" data-category="games">
                        <img src="https://i.pinimg.com/736x/d5/5b/6c/d55b6c725a66bd51dde099652c95cda4.jpg" alt="Games" class="preference-image">
                        <span class="preference-label">Video Games</span>
                        <input type="checkbox" name="categories[]" value="games" hidden>
                    </div>
                    
                    <!-- Music -->
                    <div class="preference-card" data-category="music">
                        <img src="https://i.pinimg.com/736x/d5/e3/bf/d5e3bf2224f2e1f67efe5c2036cf0292.jpg" alt="Music" class="preference-image">
                        <span class="preference-label">Music</span>
                        <input type="checkbox" name="categories[]" value="music" hidden>
                    </div>
                    
                    <!-- Documentaries -->
                    <div class="preference-card" data-category="documentaries">
                        <img src="https://i.pinimg.com/736x/39/f7/6a/39f76aa128f7910f8533428a3fcdf5c8.jpg" alt="Documentaries" class="preference-image">
                        <span class="preference-label">Documentaries</span>
                        <input type="checkbox" name="categories[]" value="documentaries" hidden>
                    </div>
                    
                    <!-- Books -->
                    <div class="preference-card" data-category="books">
                        <img src="https://i.pinimg.com/736x/60/86/09/608609cb613363a4bec0992fd87c1f9f.jpg" alt="Books" class="preference-image">
                        <span class="preference-label">Literature</span>
                        <input type="checkbox" name="categories[]" value="books" hidden>
                    </div>
                </div>
                
                <div class="actions">
                    <button type="submit" class="continue-btn" disabled>Continue</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('.preference-card').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.toggle('selected');
                const checkbox = this.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                
                const selectedCount = document.querySelectorAll('.preference-card.selected').length;
                const continueBtn = document.querySelector('.continue-btn');
                
                continueBtn.disabled = selectedCount < 3;
                
                if (this.classList.contains('selected')) {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                }
            });
        });

        document.getElementById('preferencesForm').addEventListener('submit', function(e) {
            const selectedCount = document.querySelectorAll('.preference-card.selected').length;
            if (selectedCount < 3) {
                e.preventDefault();
                alert('Please select at least 3 categories');
            }
        });
    </script>
</body>
</html>