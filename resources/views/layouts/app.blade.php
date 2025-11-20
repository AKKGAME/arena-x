<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">
        <title>ArenaX Gaming</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.7.5/sweetalert2.css" integrity="sha512-yqCpLPABHnpDe3/QgEm1OO4Ohq0BBlBtJGMh5JbhdYEb6nahIm7sbtjilfSFyzUhxdXHS/cm8+FYfNstfpxcrg==" crossorigin="anonymous" referrerpolicy="no-referrer">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    
    <body>

        <header class="app-header d-flex justify-content-between align-items-center glassmorphism">
            
            <a href="{{ route('dashboard') }}" class="logo-title-link text-decoration-none">
                <p class="logo-title-text mb-0">ArenaX Gaming</p>
            </a>

            <nav class="desktop-nav d-none d-lg-flex">
                <a href="{{ route('dashboard') }}" class="desktop-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-fill me-2"></i> Home
                </a>
                <a href="{{ url('/leaderboard') }}" class="desktop-nav-item {{ request()->is('leaderboard*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill me-2"></i> Leaderboard
                </a>
            </nav>

            <div class="user-actions d-flex align-items-center">
                @auth
                    <a href="{{ url('/wallet') }}" class="wallet-display d-flex align-items-center text-decoration-none">
                        <i class="bi bi-wallet2 me-2 fs-5"></i>
                        <span class="fw-bold text-white d-none d-lg-block">{{ number_format(Auth::user()->wallet_balance ?? 0, 0) }} Ks</span>
                        <span class="fw-bold text-white d-lg-none">{{ number_format(Auth::user()->wallet_balance ?? 0, 0) }}</span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="desktop-nav-item d-none d-lg-flex ms-3 {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <i class="bi bi-person-circle me-2"></i> Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="d-none d-lg-flex ms-2">
                        @csrf
                        <a href="{{ route('logout') }}" class="desktop-nav-item logout-btn"
                           onclick="event.preventDefault(); this.closest('form').submit();" 
                           title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </a>
                    </form>
                @endauth
            </div>
        </header>

        <main class="container main-content-area">
             {{ $slot }}
        </main>

        <nav class="bottom-nav glassmorphism d-lg-none">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-house-fill"></i><span>Home</span></a>
            <a href="{{ url('/leaderboard') }}" class="nav-item {{ request()->is('leaderboard*') ? 'active' : '' }}"><i class="bi bi-bar-chart-fill"></i><span>Leaderboard</span></a>
            <a href="{{ url('/wallet') }}" class="nav-item {{ request()->is('wallet') ? 'active' : '' }}"><i class="bi bi-wallet2"></i><span>Wallet</span></a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class="bi bi-person-circle"></i><span>Profile</span></a>
        </nav>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
    </body>
</html>