<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moralia | Thank You</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap">
    <style>
        :root {
            --primary: #2E003E;
            --secondary: #B075C2;
            --light: #FFFFFF;
            --gray: #F3F3F3;
            --dark-gray: #D9D9D9;
            --overlay: rgba(46, 0, 62, 0.7);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            position: relative;
            min-height: 100vh;
            background-image: linear-gradient(rgba(12, 12, 12, 0.7), rgba(0,0,0,0.8)),
                             url('imgs/moralia-home-bg.jpeg');
            font-family: 'Montserrat', sans-serif;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 900px;
            background: var(--light);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            min-height: 600px;
        }
        
        .hero-side {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: var(--light);
            position: relative;
            overflow: hidden;
        }
        
        .hero-side::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .hero-side::after {
            content: "";
            position: absolute;
            bottom: -80px;
            left: -30px;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }
        
        .tagline {
            font-style: italic;
            opacity: 0.9;
            font-size: 14px;
            margin-bottom: auto;
            position: relative;
            z-index: 2;
        }
        
        .hero-text {
            margin-top: auto;
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .hero-image {
            width: 180px;
            height: 180px;
            margin: 0 auto 20px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 2;
        }
        
        .form-side {
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
        }
        
        .progress-container {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .progress-text {
            font-size: 12px;
            color: var(--secondary);
            margin-right: 15px;
            font-weight: 500;
        }
        
        .progress-bar {
            flex-grow: 1;
            height: 2px;
            background: var(--dark-gray);
            border-radius: 2px;
            overflow: hidden;
        }
        
        .progress {
            height: 100%;
            width: 100%;
            background: var(--secondary);
        }
        
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .thank-you-text {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .actions {
            margin-top: auto;
        }
        
        .start-btn {
            background: var(--primary);
            color: var(--light);
            border: none;
            border-radius: 8px;
            padding: 14px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .start-btn:hover {
            background: #3d0153;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 0, 62, 0.3);
        }
        
        /* Confetti animation */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: var(--secondary);
            opacity: 0;
            z-index: 1;
            animation: confetti-fall 5s linear infinite;
        }
        
        @keyframes confetti-fall {
            0% {
                transform: translateY(-100px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(600px) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Bubble floating animation */
        .bubble {
            position: absolute;
            background: rgba(176, 117, 194, 0.15);
            border-radius: 50%;
            animation: float-up 15s infinite linear;
            z-index: 0;
        }
        
        @keyframes float-up {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.3;
            }
            100% {
                transform: translateY(-600px) translateX(100px);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Decorative bubbles -->
        <div class="bubble" style="width: 80px; height: 80px; top: 70%; left: 10%; animation-delay: 0s;"></div>
        <div class="bubble" style="width: 120px; height: 120px; top: 60%; left: 80%; animation-delay: 2s;"></div>
        <div class="bubble" style="width: 60px; height: 60px; top: 80%; left: 50%; animation-delay: 4s;"></div>
        
        <div class="hero-side">
            <div class="logo">MORALIA</div>
            <div class="tagline">"Where emotions reveal hidden truths"</div>
            
            <div class="hero-text">
                <img src="images/Untitled design (2).png" alt="Emotional journey" class="hero-image">
                <h2>Your emotional odyssey begins</h2>
                <p>Prepare to explore the unexpected corners of your soul</p>
            </div>
        </div>
        
        <div class="form-side">
            <!-- Confetti generated by JS -->
            
            <div class="progress-container">
                <div class="progress-text">JOURNEY COMPLETED</div>
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>
            </div>
            
            <h1>Thank you {{ Auth::user()->name }}!</h1>
            <p class="thank-you-text">
                Your trust honors us. Moralia has carefully prepared a tailored experience, 
                harmonized with the nuances of your inner world.
            </p>
            
            <p class="thank-you-text">
                Every recommendation, every suggestion has been chosen to resonate with your 
                unique emotional landscape.
            </p>
            
            <p class="thank-you-text">
                You are now ready to embark on a journey where every discovery 
                will reflect a facet of your being.
            </p>
            
            <div class="actions">
                <button class="start-btn">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        Begin Exploration
                    </a>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Create confetti
        function createConfetti() {
            const colors = ['#B075C2', '#2E003E', '#D9D9D9', '#FFFFFF'];
            const formSide = document.querySelector('.form-side');
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                
                // Random position
                const left = Math.random() * 100;
                const animationDuration = Math.random() * 3 + 3;
                const delay = Math.random() * 5;
                const size = Math.random() * 8 + 4;
                const color = colors[Math.floor(Math.random() * colors.length)];
                
                // Random shape (circle or square)
                if (Math.random() > 0.5) {
                    confetti.style.borderRadius = '50%';
                } else {
                    confetti.style.borderRadius = '0';
                }
                
                confetti.style.left = `${left}%`;
                confetti.style.width = `${size}px`;
                confetti.style.height = `${size}px`;
                confetti.style.backgroundColor = color;
                confetti.style.animationDuration = `${animationDuration}s`;
                confetti.style.animationDelay = `${delay}s`;
                
                formSide.appendChild(confetti);
            }
        }
        
        // Button animation
        document.querySelector('.start-btn').addEventListener('mouseover', function() {
            this.style.transform = 'scale(1.05)';
        });
        
        document.querySelector('.start-btn').addEventListener('mouseout', function() {
            this.style.transform = '';
        });
        
        // Launch confetti animation on load
        window.onload = function() {
            createConfetti();
        };
    </script>
</body>
</html>