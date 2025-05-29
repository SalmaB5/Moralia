<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | MORALIA</title>
    <style>
        :root {
            --bg: #0f0f15;
            --card: #1a1a25;
            --text: #f0f0f5;
            --primary: #6c5ce7;
            --accent: #fd79a8;
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --glow: 0 0 15px rgba(108, 92, 231, 0.5);
            --border: rgba(255, 255, 255, 0.1);
            --title-color: rgb(117, 44, 130);
            --glow-color: rgba(251, 251, 251, 0.7);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }
        
        body {
            position: relative;
            min-height: 100vh;
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), 
                             url('../../public/imgs/moralia.jpeg');
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: var(--card);
            border-radius: 24px;
            padding: 48px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }
        
        .auth-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, 
                          transparent, 
                          rgba(108, 92, 231, 0.15), 
                          transparent);
            transform: rotate(30deg);
            z-index: 1;
            animation: shine 6s infinite;
        }
        
        .auth-card::after {
            content: '';
            position: absolute;
            top: 20%;
            right: -10%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, var(--accent), transparent 70%);
            opacity: 0.15;
            z-index: 1;
            animation: float 12s infinite alternate;
            border-radius: 50%;
        }
        
        @keyframes shine {
            0% { left: -50%; }
            100% { left: 150%; }
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            50% { transform: translate(-30px, -20px); }
            100% { transform: translate(10px, 20px); }
        }
        
        .auth-content {
            position: relative;
            z-index: 2;
        }
        
        .brand-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .brand-logo {
            font-size: 2.4rem;
            font-weight: 800;
            -webkit-background-clip: text;
            background-clip: text;
            color: white;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }
        
        .brand-subtitle {
            font-size: 1rem;
            opacity: 0.7;
            letter-spacing: 1px;
            font-style: italic;
        }
        
        .input-field {
            margin-bottom: 24px;
            position: relative;
        }
        
        .input-label {
            display: block;
            margin-bottom: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .input-control {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .input-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: var(--glow);
        }
        
        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 30px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
        }
        
        .remember-check {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            accent-color: var(--primary);
        }
        
        .forgot-link {
            color: var(--accent);
            text-decoration: none;
            font-size: 0.9rem;
            transition: opacity 0.3s;
        }
        
        .forgot-link:hover {
            opacity: 0.8;
        }
        
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(108, 92, 231, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(108, 92, 231, 0.4);
        }
        
        .submit-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0) 45%,
                rgba(255, 255, 255, 0.3) 48%,
                rgba(255, 255, 255, 0.3) 52%,
                rgba(255, 255, 255, 0) 55%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            animation: shine-btn 3s infinite;
        }
        
        @keyframes shine-btn {
            0% { left: -50%; }
            100% { left: 150%; }
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 32px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .register-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            margin-left: 5px;
            transition: opacity 0.3s;
        }
        
        .register-link:hover {
            opacity: 0.8;
        }
        
        .error-message {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 8px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-content">
            <div class="brand-header">
                <div class="brand-logo">MORALIA</div>
                <div class="brand-subtitle">"Hidden truths rise where emotions dare"</div>
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="input-field">
                    <label class="input-label" for="email">Email</label>
                    <input class="input-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="input-field">
                    <label class="input-label" for="password">Mot de passe</label>
                    <input class="input-control" id="password" type="password" name="password" required>
                    @error('password') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                
                <div class="remember-row">
                    <div class="remember-me">
                        <input class="remember-check" type="checkbox" name="remember" id="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">
                    <span style="position: relative; z-index: 2">Se connecter</span>
                </button>
            </form>
            
            <div class="auth-footer">
                Nouveau sur MORALIA ? <a href="{{ route('register') }}" class="register-link">Créer un compte</a>
            </div>
        </div>
    </div>
</body>
</html>