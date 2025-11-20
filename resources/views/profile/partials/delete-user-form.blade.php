<section x-data="{ confirmingUserDeletion: false }">
    <header>
        <h2 class="match-title" style="font-size: 1.4rem;">
            {{ __('Delete Account') }}
        </h2>

        <p class="match-league-name" style="font-size: 0.9rem; margin-top: 5px;">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

    <button 
        type="button"
        @click="confirmingUserDeletion = true" 
        class="btn-danger mt-4" 
        style="width: 180px; font-size: 1rem;"
    >
        {{ __('Delete Account') }}
    </button>

    <div 
        class="modal fade" 
        id="confirm-user-deletion-modal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modalLabel"
        aria-hidden="true"
        x-show="confirmingUserDeletion"
        x-on:keydown.escape.window="confirmingUserDeletion = false"
        x-transition
        x-init="$watch('confirmingUserDeletion', value => {
            if (value) {
                new bootstrap.Modal($el).show();
            } else {
                bootstrap.Modal.getInstance($el).hide();
            }
            
            $el.addEventListener('hidden.bs.modal', event => {
                confirmingUserDeletion = false;
            })
        })"
        style="display: none;"
    >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" id="registrationModal"> <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-0">
                        <h5 class="modal-title auth-title fs-5" id="modalLabel" style="color: #FF4136; font-size: 1.8rem;">
                            {{ __('Are you sure?') }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" @click="confirmingUserDeletion = false" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">
                        <p class="text-secondary text-center mb-4">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div class="form-group">
                            <label for="password" class="form-label-gold">{{ __('Password') }}</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-input-dark"
                                placeholder="{{ __('Password') }}"
                                required
                            />
                            <div class="form-error mt-2">
                                <x-input-error :messages="$errors->userDeletion->get('password')" />
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 d-flex gap-3">
                        <button type="button" class="btn-secondary" @click="confirmingUserDeletion = false" style="font-size: 1rem; width: 120px;">
                            {{ __('Cancel') }}
                        </button>

                        <button type="submit" class="btn-danger" style="font-size: 1rem; width: 180px;">
                            {{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>