<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Welcome to ArenaX Gaming</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* ==================================================================
            Body ကို အလယ်မှာ ပို့ပြီး welcome box တစ်ခု ဆောက်ပါမယ်။
            CSS class တွေက app.css ထဲမှာ ရှိပြီးသားတွေကို ပြန်သုံးထားပါတယ်။
            ==================================================================
            */
            body {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                padding: 1.5rem; /* ဖုန်းတွေမှာ ဘေးကပ်မနေအောင် */
            }

            .welcome-container {
                max-width: 420px;
                width: 100%;
                text-align: center;
                
                /* --- ကျွန်တော်တို့ရဲ့ app.css ထဲက Glass/Card Style --- */
                background: rgba(26, 29, 36, 0.85); 
                backdrop-filter: blur(12px);
                border: 1px solid var(--card-border-color);
                border-radius: 15px;
                padding: 2.5rem 2rem;
                box-shadow: 0 0 35px var(--orange-glow);
            }

            .welcome-title {
                /* --- app.css ထဲက Orbitron Font Style --- */
                font-family: 'Orbitron', sans-serif;
                font-size: 2.8rem;
                font-weight: 700;
                color: var(--accent-gold);
                margin-bottom: 0.5rem;
                text-shadow: 0 0 10px var(--gold-glow);
            }

            .welcome-subtitle {
                color: var(--text-secondary);
                font-size: 1.1rem;
                margin-bottom: 2.5rem;
            }

            .welcome-actions a {
                /* --- Button Style တွေကို ပြန်သုံးမယ် --- */
                display: block;
                text-decoration: none;
                font-weight: 700;
                border-radius: 50px;
                padding: 12px;
                font-size: 1.1rem;
                transition: all 0.25s ease-out;
                margin-bottom: 1rem;
                border: none;
            }

            /* --- Login Button (Orange/Gold Gradient) --- */
            .btn-login {
                background: linear-gradient(90deg, var(--accent-orange), #c77400);
                color: var(--text-primary) !important;
                box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            }
            .btn-login:hover {
                background: linear-gradient(90deg, var(--accent-orange), var(--accent-gold));
                transform: translateY(-2px) scale(1.02);
                box-shadow: 0 6px 15px var(--orange-glow);
            }

            /* --- Register Button (Green Gradient) --- */
            .btn-register {
                background: linear-gradient(90deg, var(--slot-open), #388E3C);
                color: var(--text-primary) !important;
                box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            }
            .btn-register:hover {
                background: linear-gradient(90deg, #66BB6A, var(--slot-open));
                transform: translateY(-2px) scale(1.02);
                box-shadow: 0 6px 15px var(--green-glow);
            }
        </style>
    </head>
    
    <body>

        <div class="welcome-container">
            
            <h1 class="welcome-title">ArenaX</h1>
            <p class="welcome-subtitle">Your Gaming Arena Awaits</p>

            <div class="welcome-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-login">
                        <i class="bi bi-controller"></i> Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i> Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-register">
                            <i class="bi bi-person-plus-fill"></i> Create Account
                        </a>
                    @endif
                @endauth
            </div>

        </div>

    </body>
</html>