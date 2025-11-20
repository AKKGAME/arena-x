<x-guest-layout>
    <x-slot name="title">Member Login</x-slot>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="phone_number" class="form-label-gold">{{ __('Phone Number') }}</label>
            <input id="phone_number" 
                   type="tel" 
                   name="phone_number" 
                   class="form-input-dark" 
                   value="{{ old('phone_number') }}" 
                   required 
                   autofocus 
                   autocomplete="phone" />
            <div class="form-error">
                <x-input-error :messages="$errors->get('phone_number')" />
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="form-label-gold">{{ __('Password') }}</label>
            <input id="password" 
                   type="password"
                   name="password"
                   class="form-input-dark"
                   required 
                   autocomplete="current-password" />
            <div class="form-error">
                <x-input-error :messages="$errors->get('password')" />
            </div>
        </div>

        <div class="form-group form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">
                {{ __('Remember me') }}
            </label>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-4">
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="mt-4">
            <button type="submit" class="btn-list-standings w-100" style="font-size: 1.1rem;">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>