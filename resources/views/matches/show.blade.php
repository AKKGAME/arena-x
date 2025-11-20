<x-app-layout>
    <div class="container main-content-area">
        @if ($errorMessage)
            <div class="alert alert-danger text-center mt-3">{{ $errorMessage }}</div>
        @endif

        @if ($match)
            @php
                $match_status = strtolower($match->status);
                $status_text = $match->status_text; 
                $status_class = $match->status_class;
                $total_slots = $match->total_slots ?? 25;
                // Note: $league object is passed directly via Route Model Binding
            @endphp
            <section class="mt-4 mb-5">
                
                <a href="{{ route('dashboard') }}" class="back-to-home-link mb-4 d-block">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>

                <div class="detail-card">
                    <div class="detail-header">
                        <span class="status-badge-lg {{ $status_class }}">
                            {{ $status_text }}
                        </span>
                        <p class="text-secondary mt-3 mb-1"><i class="bi bi-trophy-fill me-1"></i> League: {{ $league->name ?? 'N/A' }}</p>
                        <h1 class="detail-title">{{ $match->match_name }}</h1>
                    </div>

                    <div class="match-info-box">
                        <div class="row g-3">
                            <div class="col-6">
                                <p class="info-label mb-0">MAP</p>
                                <p class="info-value mb-0"><i class="bi bi-geo-alt-fill me-1"></i> {{ $match->map_name }}</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="info-label mb-0">SCHEDULE TIME</p>
                                <p class="info-value mb-0">{{ $match->match_time->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5 space-y-3">
                        @if ($match_status === 'upcoming')
                            
                            <h6 class="text-accent-orange fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2">
                                <i class="bi bi-person-badge-fill me-1"></i> SELECT YOUR TEAM SLOT ({{ $total_slots }} Max)
                            </h6>
                            
                            <div class="team-grid">
                                @for ($i = 1; $i <= $total_slots; $i++)
                                    @php
                                        $registration = $registered_slots->get($i); 
                                        
                                        $slot_status_class = 'slot-open';
                                        $slot_status_text = 'OPEN';
                                        $team_name_display = 'Team-'. $i;
                                        $modal_target = 'data-bs-toggle="modal" data-bs-target="#registrationModal"';
                                        $json_data = '';

                                        if ($registration) {
                                            $team_name_display = htmlspecialchars($registration->team_name);
                                            
                                            if (strtolower($registration->status) === 'reserved') {
                                                $slot_status_class = 'slot-reserved';
                                                $slot_status_text = 'RESERVED';
                                                $modal_target = ''; 
                                            } else {
                                                $slot_status_class = 'slot-full';
                                                $slot_status_text = 'FULL';
                                                $modal_target = 'data-bs-toggle="modal" data-bs-target="#viewTeamModal"';
                                                $json_data = "data-team-details='" . htmlspecialchars(json_encode($registration), ENT_QUOTES, 'UTF-8') . "'";
                                            }
                                        }
                                    @endphp

                                    <a href="#" {!! $modal_target !!} data-slot-id="{{ $i }}" {!! $json_data !!} class="team-card {{ $slot_status_class }} text-decoration-none">
                                        <div class="slot-team-name">
                                            {{ $team_name_display }}
                                            @if ($slot_status_class === 'slot-open')
                                                <span class="slot-number-label">(#{{ $i }})</span>
                                            @endif
                                        </div>
                                        <div class="slot-status status-{{ strtolower($slot_status_text) }}">
                                            {{ $slot_status_text }}
                                        </div>
                                    </a>
                                @endfor
                            </div>
                            <p class="text-center text-secondary text-sm mt-3" style="font-size: 0.85rem;">Match will be locked 15 minutes before start time.</p>

                        @elseif ($match_status === 'live')
                            <a href="{{ $match->stream_link }}" target="_blank" class="btn-action-primary">
                                <i class="bi bi-play-circle-fill me-2"></i> Watch Live Stream
                            </a>
                            <a href="{{ url('leaderboard?league_id=' . $league->id . '&match_id=' . $match->id) }}" class="btn-action-secondary mt-3">
                                <i class="bi bi-bar-chart-fill me-2"></i> View Standings
                            </a>
                            
                        @elseif ($match_status === 'finished')
                            <a href="{{ url('leaderboard?league_id=' . $league->id . '&match_id=' . $match->id) }}" class="btn-action-primary">
                                <i class="bi bi-bar-chart-fill me-2"></i> View Final Standings
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    </div>

    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content themed-modal-content">
          
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-warning">
              <i class="bi bi-person-badge-fill me-2"></i> Registration - Slot #<span id="slotNumberDisplay"></span>
            </h5>
            <span class="step-indicator" id="stepIndicator">Step 1 of 3</span>
          </div>
          
          <form id="teamRegistrationForm" method="POST" action="{{ route('matches.register') }}">
            @csrf
            <input type="hidden" name="slot_id" id="hiddenSlotId">
            <input type="hidden" name="match_id" value="{{ $match->id }}">
            <input type="hidden" name="league_id" value="{{ $league->id }}">
            <div class="modal-body">  
              
              <div class="form-step active" data-step="1">
                <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2 d-flex align-items-center">
                  <span class="badge rounded-pill me-2 px-3 py-1" style="background-color: var(--accent-gold); color: var(--primary-bg); font-size: 0.9rem;">STEP 1</span>
                  <span style="color: var(--text-primary);">Team Details</span>
                </h5>
                <div class="mb-3">
                  <label class="form-label-gold">Team Name (Required)</label>
                  <input type="text" name="team_name" class="form-input-dark" placeholder="e.g., ArenaX Conquerors" required>
                </div>
                 <div class="mb-3 player-section"> 
                  <h6 class="fw-bold text-warning mb-3">Player 1 (Captain)</h6>
                  <div class="row g-2">
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">IGN (In-Game Name) <span class="text-danger">*</span></label>
                      <input type="text" name="player_1_ign" class="form-input-dark" required placeholder="Captain's Name">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">PUBG ID (Optional)</label>
                      <input type="text" name="player_1_pubgid" class="form-input-dark" placeholder="ID (e.g., 5123456789)">
                    </div>
                  </div>
                  <div class="row g-2">
                    <div class="col-12 mb-3">
                      <label class="form-label-gold">Captain Contact Number <span class="text-danger">*</span></label>
                      <input type="tel" name="captain_contact" class="form-input-dark" required placeholder="09xxxxxxxxx">
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="form-step" data-step="2">
                <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2 d-flex align-items-center">
                  <span class="badge rounded-pill me-2 px-3 py-1" style="background-color: var(--accent-gold); color: var(--primary-bg); font-size: 0.9rem;">STEP 2</span>
                  <span style="color: var(--text-primary);">Player 2 & 3</span>
                </h5>
                <div class="mb-3 player-section"> 
                  <h6 class="fw-bold text-warning mb-3">Player 2</h6>
                  <div class="row g-2">
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">IGN (In-Game Name) <span class="text-danger">*</span></label>
                      <input type="text" name="player_2_ign" class="form-input-dark" required placeholder="Player 2 Name">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">PUBG ID (Optional)</label>
                      <input type="text" name="player_2_pubgid" class="form-input-dark" placeholder="ID (e.g., 5123456789)">
                    </div>
                  </div>
                </div>
                <div class="mb-3 player-section"> 
                  <h6 class="fw-bold text-warning mb-3">Player 3</h6>
                  <div class="row g-2">
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">IGN (In-Game Name) <span class="text-danger">*</span></label>
                      <input type="text" name="player_3_ign" class="form-input-dark" required placeholder="Player 3 Name">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">PUBG ID (Optional)</label>
                      <input type="text" name="player_3_pubgid" class="form-input-dark" placeholder="ID (e.g., 5123456789)">
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-step" data-step="3">
                <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2 d-flex align-items-center">
                  <span class="badge rounded-pill me-2 px-3 py-1" style="background-color: var(--accent-gold); color: var(--primary-bg); font-size: 0.9rem;">STEP 3</span>
                  <span style="color: var(--text-primary);">Final Player & Confirmation</span>
                </h5>
                <div class="mb-3 player-section"> 
                  <h6 class="fw-bold text-warning mb-3">Player 4</h6>
                  <div class="row g-2">
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">IGN (In-Game Name) <span class="text-danger">*</span></label>
                      <input type="text" name="player_4_ign" class="form-input-dark" required placeholder="Player 4 Name">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label-gold">PUBG ID (Optional)</label>
                      <input type="text" name="player_4_pubgid" class="form-input-dark" placeholder="ID (e.g., 5123456789)">
                    </div>
                  </div>
                </div>
                <p class="text-center text-secondary text-lg mt-4">
                  Registration fee: 
                  <span class="text-accent-gold fw-bold">{{ number_format($match->registration_fee ?? 0) }} Ks</span>
                </p>
                <p class="text-center text-secondary text-xs mt-2" style="font-size: 0.8rem;">
                  Your balance will be deducted upon submission.
                </p>
              </div>

            </div>
            
            <div class="modal-footer">
                <div class="row w-100 g-2"> <div class="col-6">
                        <button type="button" class="btn btn-secondary w-100" id="btn-prev" style="display: none;">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </button>
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal" id="btn-cancel">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-info fw-bold w-100" id="btn-next">
                            Next <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                        <button type="submit" class="btn btn-warning fw-bold w-100" id="btn-submit" style="display: none;">
                            <i class="bi bi-check-circle-fill me-1"></i> Register Team
                        </button>
                    </div>
                </div>
            </div>
          </form>
          
        </div>
      </div>
    </div>

    <div class="modal fade" id="viewTeamModal" tabindex="-1" aria-labelledby="viewTeamModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content themed-modal-content">
          
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-warning">
              <i class="bi bi-eye-fill me-2"></i> Team Details - Slot #<span id="view-slot-id"></span>
            </h5>
          </div>
            
            <div class="modal-body">  
                
                <h6 class="text-accent-gold fw-bold mb-3 border-bottom border-secondary border-opacity-50 pb-2">
                    Team Information
                </h6>
                
                <div class="player-section" style="border: 1px solid var(--accent-gold); background: rgba(255, 215, 0, 0.05);"> 
                    <h3 class="fw-bold text-white mb-2 detail-title" style="font-size: 1.8rem;" id="view-team-name">Team Name</h3>
                    <p class="mb-0 text-warning view-captain-contact">
                        <i class="bi bi-telephone-fill me-2"></i>
                        <span id="view-captain-contact">09xxxxxxxxx</span>
                    </p>
                </div>
                
                <h6 class="text-accent-gold fw-bold mt-4 mb-3 border-bottom border-secondary border-opacity-50 pb-2">
                    Player Roster
                </h6>

                <div id="view-player-roster-list">
                    </div>

            </div>
            
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
                  <i class="bi bi-x-circle me-1"></i> Close
              </button>
            </div>
          
        </div>
      </div>
    </div>
    
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            background: 'var(--secondary-bg)',
            color: 'var(--text-primary)'
        });
    </script>
    @endif

    @if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Registration Failed',
            text: '{{ session('error') }}',
            background: 'var(--secondary-bg)',
            color: 'var(--text-primary)',
            confirmButtonColor: 'var(--accent-orange)'
        });
    </script>
    @endif

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Failed',
            text: 'Please check the form fields. {{ $errors->first() }}',
            background: 'var(--secondary-bg)',
            color: 'var(--text-primary)',
            confirmButtonColor: 'var(--accent-orange)'
        });
    </script>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        function vibrateOnClick() { if ('vibrate' in navigator) navigator.vibrate(50); }
        document.querySelectorAll('.btn-action-primary, .btn-action-secondary, .team-card').forEach(btn => btn.addEventListener('click', vibrateOnClick));

        const regModalEl = document.getElementById('registrationModal');
        const viewModalEl = document.getElementById('viewTeamModal');
        
        // Removed programatic instantiation: const regModal = regModalEl ? new bootstrap.Modal(regModalEl) : null;
        
        if (regModalEl) {
            let currentStep = 1;
            const totalSteps = 3;
            // ... (variables for stepIndicator, btns, etc.)
            const stepIndicator = regModalEl.querySelector('#stepIndicator');
            const btnPrev = regModalEl.querySelector('#btn-prev');
            const btnNext = regModalEl.querySelector('#btn-next');
            const btnCancel = regModalEl.querySelector('#btn-cancel');
            const btnSubmit = regModalEl.querySelector('#btn-submit');
            const formSteps = regModalEl.querySelectorAll('.form-step');

            function showStep(stepNumber) {
                // ... (showStep logic, no changes)
                formSteps.forEach(step => step.classList.remove('active'));
                regModalEl.querySelector(`.form-step[data-step="${stepNumber}"]`).classList.add('active');
                stepIndicator.textContent = `Step ${stepNumber} of ${totalSteps}`;
                
                btnPrev.style.display = (stepNumber === 1) ? 'none' : 'block';
                btnCancel.style.display = (stepNumber === 1) ? 'block' : 'none';
                btnNext.style.display = (stepNumber === totalSteps) ? 'none' : 'block';
                btnSubmit.style.display = (stepNumber === totalSteps) ? 'block' : 'none';
                
                const firstInput = regModalEl.querySelector(`.form-step[data-step="${stepNumber}"] input[required]`);
                if (firstInput) {
                    firstInput.focus();
                }
            }
            
            function validateStep(stepNumber) {
                const currentStepEl = regModalEl.querySelector(`.form-step[data-step="${stepNumber}"]`);
                const requiredInputs = currentStepEl.querySelectorAll('input[required]');
                let isValid = true;
                
                requiredInputs.forEach(input => {
                    if (!input.value.trim()) {
                        input.style.borderColor = 'red'; 
                        isValid = false;
                    } else {
                        input.style.borderColor = ''; // Valid হলে border style ရှင်း
                    }
                });
                
                if (!isValid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Information',
                        text: 'Please fill in all required fields marked with *',
                        background: 'var(--secondary-bg)',
                        color: 'var(--text-primary)',
                        confirmButtonColor: 'var(--accent-orange)'
                    });
                }
                return isValid;
            }

            btnNext.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    currentStep++;
                    showStep(currentStep);
                }
            });

            btnPrev.addEventListener('click', function() {
                currentStep--;
                showStep(currentStep);
            });
            
            // Registration Modal show event
            regModalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                
                if (!button || !button.classList.contains('slot-open')) {
                    event.preventDefault();
                    return;
                }

                const slotId = button.getAttribute('data-slot-id');
                regModalEl.querySelector('#slotNumberDisplay').textContent = slotId;
                regModalEl.querySelector('#hiddenSlotId').value = slotId;
                
                currentStep = 1;
                showStep(1);
                
                // Form အဟောင်းကို ရှင်းလင်းပါ
                regModalEl.querySelector('form').reset();
                // Validation border တွေကို ရှင်းလင်းပါ
                regModalEl.querySelectorAll('input[required]').forEach(input => input.style.borderColor = '');
            });
        }

        
        // (ပြင်ဆင်ပြီး) View Team Modal Logic (Roster Card Generation)
        if (viewModalEl) {
            viewModalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; 

                if (!button || !button.classList.contains('slot-full')) {
                     event.preventDefault();
                     return;
                }
                
                const detailsJson = button.getAttribute('data-team-details');
                if (!detailsJson) return; 

                const details = JSON.parse(detailsJson);
                
                // Header Info ဖြည့်ပါ
                viewModalEl.querySelector('#view-slot-id').textContent = button.getAttribute('data-slot-id');
                viewModalEl.querySelector('#view-team-name').textContent = details.team_name;
                viewModalEl.querySelector('#view-captain-contact').textContent = details.captain_contact || 'N/A';
                
                const rosterList = viewModalEl.querySelector('#view-player-roster-list');
                rosterList.innerHTML = ''; // Roster အဟောင်းကို ရှင်း

                // Player တွေကို Loop ပတ်ပြီး Card အသစ်တွေ ဆောက်ပါ
                details.players.forEach((player, index) => {
                    const isCaptain = (index === 0);
                    
                    const playerCard = `
                        <div class="view-player-card" style="display: flex; justify-content: space-between; align-items: center; padding: 15px;">
                            
                            <div class="d-flex align-items-center" style="gap: 15px;">
                                <i class="bi bi-person-circle fs-4 ${isCaptain ? 'text-warning' : 'text-secondary'}"></i>
                                <div>
                                    <div class="ign ${isCaptain ? 'text-warning' : 'text-primary'}" style="font-family: 'Orbitron', sans-serif; font-size: 1.2rem; font-weight: 600;">
                                        ${player.ign || 'N/A'}
                                        ${isCaptain ? '<span class="badge rounded-pill ms-2" style="background: var(--accent-gold); color: var(--primary-bg); font-size: 0.7rem;">CAPTAIN</span>' : ''}
                                    </div>
                                    <div class="pubgid">${player.pubg_id || 'No ID'}</div>
                                </div>
                            </div>

                            <div class="text-end">
                                <span class="text-secondary" style="font-size: 0.8rem;">ROLE</span>
                                <div class="text-white fw-bold">${isCaptain ? 'LEADER' : 'MEMBER'}</div>
                            </div>
                        </div>
                    `;
                    rosterList.innerHTML += playerCard;
                });
            });
        }
    });
    </script>
    @endpush

</x-app-layout>