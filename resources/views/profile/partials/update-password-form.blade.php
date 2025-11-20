<section>
    <header>
        <h2 class="match-title" style="font-size: 1.4rem;">
            {{ __('Update Password') }}
        </h2>

        <p class="match-league-name" style="font-size: 0.9rem; margin-top: 5px;">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password" class="form-label-gold">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-input-dark" autocomplete="current-password" />
            
            <div class="form-error">
                @error('current_password', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="update_password_password" class="form-label-gold">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="form-input-dark" autocomplete="new-password" />
            
            <div class="form-error">
                @error('password', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation" class="form-label-gold">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input-dark" autocomplete="new-password" />
            
            <div class="form-error">
                @error('password_confirmation', 'updatePassword')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 mt-4">
            <button type="submit" class="btn-list-standings" style="width: 120px; font-size: 1rem;">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)" class="text-sm" style="color: var(--slot-open);">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>