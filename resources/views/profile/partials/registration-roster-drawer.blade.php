<div class="roster-drawer-container">
    
    <div class="drawer-player-header mb-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-lines-fill me-2"></i> Player Roster</span>
        <span class="text-white fw-normal" style="font-size: 0.85rem;">
            Contact: <span class="text-accent-gold fw-bold">{{ $registration->captain_contact }}</span>
        </span>
    </div>

    @forelse($registration->players as $index => $player)
        @php
            $is_captain = ($index == 0);
            $bg_style = $is_captain ? 'background: rgba(255, 215, 0, 0.05); border: 1px solid var(--accent-gold);' : '';
        @endphp
        
        <div class="drawer-player-item d-flex justify-content-between align-items-center rounded p-3 mb-2" 
             style="{{ $bg_style }} border-color: rgba(255, 255, 255, 0.05);">
            
            <div class="d-flex align-items-center" style="gap: 15px;">
                <i class="bi bi-person-circle fs-4 {{ $is_captain ? 'text-accent-gold' : 'text-secondary' }}"></i>
                
                <div>
                    <span class="fw-bold d-block" style="font-size: 0.8rem; color: {{ $is_captain ? 'var(--accent-gold)' : 'var(--text-secondary)' }};">
                        PLAYER {{ $index + 1 }} 
                        @if ($is_captain) 
                           <span class="badge rounded-pill ms-1" style="background: var(--accent-gold); color: var(--primary-bg); font-size: 0.65rem;">CAPTAIN</span>
                        @endif
                    </span>
                    
                    <span class="ign" style="font-family: 'Orbitron', sans-serif; font-size: 1.1rem; color: {{ $is_captain ? 'var(--accent-gold)' : 'var(--text-primary)' }};">
                        {{ $player->ign }}
                    </span>
                </div>
            </div>

            <div class="text-end">
                <span class="text-secondary d-block" style="font-size: 0.8rem;">PUBG ID</span>
                <span class="pubgid" style="font-weight: 600; color: var(--text-primary);">{{ $player->pubg_id ?? 'N/A' }}</span>
            </div>
        </div>
    @empty
        <p class="text-secondary text-center py-3">No player data found for this team.</p>
    @endforelse
</div>