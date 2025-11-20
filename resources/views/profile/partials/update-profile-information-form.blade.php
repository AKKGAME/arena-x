<section x-data="{ editing: false }">
    <header>
        <h2 class="match-title" style="font-size: 1.4rem;">
            {{ __('Profile Information') }}
        </h2>

        <p class="match-league-name" style="font-size: 0.9rem; margin-top: 5px;">
            {{ __("Manage your account's profile information and email address.") }}
        </p>
    </header>

    <div x-show="! editing" class="mt-4">
        
        <div class="profile-display-row">
            <span class="profile-display-label">{{ __('Name') }}</span>
            <span class="profile-display-value">{{ $user->name }}</span>
        </div>

        <div class="profile-display-row">
            <span class="profile-display-label">{{ __('Email') }}</span>
            <span class="profile-display-value">{{ $user->email }}</span>
        </div>

        <div class="profile-display-row">
            <span class="profile-display-label">{{ __('Phone') }}</span>
            <span class="profile-display-value">{{ $user->phone_number ?? 'N/A' }}</span>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="button" @click="editing = true" class="btn-edit-toggle">
                <i class="bi bi-pencil-fill me-1"></i> {{ __('Edit Profile') }}
            </button>
        </div>
    </div>


    <form x-show="editing" x-transition method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name" class="form-label-gold">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="form-input-dark" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <div class="form-error">
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="form-label-gold">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="form-input-dark" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <div class="form-error">
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-secondary">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="auth-link" style="text-decoration: underline;">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm" style="color: var(--slot-open);">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>
        
        @if (isset($user->phone_number))
        <div class="form-group">
            <label for="phone_number" class="form-label-gold">{{ __('Phone Number') }}</label>
            <input id="phone_number" name="phone_number" type="text" class="form-input-dark" value="{{ old('phone_number', $user->phone_number) }}" autocomplete="phone" />
            <div class="form-error">
                @error('phone_number')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>
        @endif


        <div class="d-flex align-items-center justify-content-between mt-4">
            <button type="button" @click="editing = false" class="btn-secondary" style="width: 120px; font-size: 1rem;">
                {{ __('Cancel') }}
            </button>
            
            <div class="d-flex align-items-center gap-4">
                <button type="submit" class="btn-list-standings" style="width: 120px; font-size: 1rem;">{{ __('Save') }}</button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)" class="text-sm" style="color: var(--slot-open);">{{ __('Saved.') }}</p>
                @endif
            </div>
        </div>
    </form>
</section>