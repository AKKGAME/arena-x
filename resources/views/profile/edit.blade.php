<x-app-layout>
    
    <h5 class="section-title">Profile Settings</h5>

    <div class="row">

        <div class="col-lg-8">
            
            <div class="profile-overview-card mb-4">
                <div class="profile-avatar-container">
                    <i class="bi bi-person-fill profile-avatar-placeholder"></i> 
                </div>
                <div class="profile-info-display">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p>{{ Auth::user()->email }}</p>
                    <p class="text-success mt-1"><i class="bi bi-shield-lock-fill me-1"></i> Account Secure</p>
                </div>
            </div>

            <div class="mb-4">
                <div class="match-item">
                    <a href="{{ route('profile.registrations') }}" class="text-decoration-none d-block">
                        <h5 class="match-title mb-1" style="font-size: 1.1rem; color: var(--accent-orange);">
                            <i class="bi bi-controller me-2"></i> My Team Registrations
                        </h5>
                        <p class="match-league-name mb-0">
                            View status, players, and match details.
                        </p>
                    </a>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="match-item">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="mb-4 mb-lg-0"> 
                <div class="match-item">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            
            @auth
            <div class="mb-4 d-none d-lg-block">
                <div class="live-match-card">
                    <h6 class="text-secondary mb-0">Wallet Balance</h6>
                    <div class="balance-amount-display">
                        <i class="bi bi-wallet2 me-2 fs-5" style="color: var(--accent-gold);"></i>
                        <span class="fw-bold" style="color: var(--accent-gold);">
                            {{ number_format(Auth::user()->wallet_balance ?? 0, 0) }} Ks
                        </span>
                    </div>
                </div>
            </div>
            @endauth

            <!-- <div class="mb-4">
                <div class="match-item match-item-finished">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> -->
            
        </div>
        
    </div>
</x-app-layout>