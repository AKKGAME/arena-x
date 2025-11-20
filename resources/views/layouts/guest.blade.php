<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                /* app.css က animated background ကို ယူသုံးပါမယ် */
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                padding: 1.5rem;
            }

            .auth-card {
                max-width: 450px; /* Form အတွက် နည်းနည်း ပိုကျယ်ပါမယ် */
                width: 100%;
                
                /* --- app.css ထဲက Glass/Card Style --- */
                background: rgba(26, 29, 36, 0.85); 
                backdrop-filter: blur(12px);
                border: 1px solid var(--card-border-color);
                border-radius: 15px;
                padding: 2rem 2.5rem;
                box-shadow: 0 0 35px var(--orange-glow);
            }

            .auth-title {
                /* --- app.css ထဲက Orbitron Font Style --- */
                font-family: 'Orbitron', sans-serif;
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--accent-gold);
                margin-bottom: 0.5rem;
                text-shadow: 0 0 10px var(--gold-glow);
                text-align: center;
            }
            
            .auth-subtitle {
                color: var(--text-secondary);
                font-size: 1.1rem;
                margin-bottom: 2rem;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="auth-card">
            <a href="/">
                <h1 class="auth-title">ArenaX</h1>
            </a>

            @if (isset($title))
                <h2 class="auth-subtitle">{{ $title }}</h2>
            @endif

            {{ $slot }}
        </div>
    </body>
</html>