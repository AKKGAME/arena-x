<x-app-layout>

<div class="container py-3">

    <h5 class="section-title mb-4">My Registration History</h5>

    @forelse ($registrations as $registration)
        @php
            $status = strtolower($registration->status);
            $status_class = "badge-status-$status";
            $target_id = "rosterDrawer_{$registration->id}";
        @endphp

        <div class="registration-card shadow-sm rounded-4 p-3 mb-3"
             style="border-left: 5px solid var(--accent-orange);"> <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h5 class="fw-bold mb-1">{{ $registration->team_name }}</h5>
                    <div class="small" style="color: var(--text-secondary);">
                        Slot #{{ $registration->slot_id }} · 
                        {{ $registration->pubgMatch->match_name }}
                    </div>
                </div>

                <span class="badge px-3 py-2 rounded-pill {{ $status_class }}">
                    {{ strtoupper($registration->status) }}
                </span>
            </div>

            <div class="small" style="color: var(--text-secondary); margin-bottom: 12px;">
                Registered on {{ $registration->created_at->format('M d, Y - H:i A') }}
            </div>

            <button class="btn btn-themed-roster px-4 py-2 rounded-3 w-100"
                    data-bs-toggle="collapse"
                    data-bs-target="#{{ $target_id }}">
                View Team Roster
            </button>

        </div>

        <div class="collapse mb-3" id="{{ $target_id }}">
            <div class="roster-drawer-content p-3 shadow-sm">
                @include('profile.partials.registration-roster-drawer', ['registration' => $registration])
            </div>
        </div>

    @empty

        <div class="text-center py-5" style="color: var(--text-secondary);">
            <i class="bi bi-controller fs-1 mb-3"></i>
            <div class="fs-5 mb-2">No team registrations found.</div>
            <a href="{{ route('dashboard') }}" class="btn btn-themed-roster px-4 py-2 rounded-3">
                Start Registering Now
            </a>
        </div>

    @endforelse

</div>

</x-app-layout>