<x-guest-layout>
    <x-slot name="title">Create Account</x-slot>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label-gold">{{ __('Name') }}</label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   class="form-input-dark" 
                   value="{{ old('name') }}"  {{-- FIX: :value="old('name')" is replaced --}}
                   required 
                   autofocus 
                   autocomplete="name" />
            <div class="form-error">
                {{-- FIX: Replaced <x-input-error> with @error --}}
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            {{-- FIX: Label for Phone Number --}}
            <label for="phone_number" class="form_label_gold">{{ __('Phone Number') }}</label>
            <input id="phone_number" 
                   type="tel"
                   name="phone_number"
                   class="form-input-dark" 
                   value="{{ old('phone_number') }}"
                   required 
                   autocomplete="tel" /> {{-- FIX: Autocomplete set to 'tel' --}}
            <div class="form-error">
                {{-- FIX: Targeting the correct 'phone_number' error bag --}}
                @error('phone_number')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="form-label-gold">{{ __('Password') }}</label>
            <input id="password" 
                   type="password"
                   name="password"
                   class="form-input-dark"
                   required 
                   autocomplete="new-password" />
            <div class="form-error">
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label-gold">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" 
                   type="password"
                   name="password_confirmation" 
                   class="form-input-dark"
                   required 
                   autocomplete="new-password" />
            <div class="form-error">
                @error('password_confirmation')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center mt-4">
             <a class="auth-link" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn-join-now w-100" style="font-size: 1.1rem;">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</x-guest-layout>