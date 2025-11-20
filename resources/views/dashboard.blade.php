<x-app-layout>
    @if ($errorMessage)
        <div class="alert alert-danger text-center mt-3">{{ $errorMessage }}</div>
    @endif

    <section class="section full mb-5">
        <div class="owl-carousel owl-theme" id="homebanner">
            @forelse ($banners as $banner)
                <div class="item">
                    <div class="banner-item-wrapper"> 
                        <img src="storage/{{ $banner->img }}" class="banner-img" alt="Promotional Banner">
                    </div>
                </div>
            @empty
                <div class="item">
                    <div class="no-banner-placeholder">
                        <span>No Banners Available</span>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <div class="row">
        
        @if ($live_match_info)
            <div class="col-lg-5">
                <section class="mb-5">
                    <h5 class="section-title">LIVE ACTION</h5>
                    <div class="live-match-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="live-badge-lg">LIVE NOW</span>
                            <span class="text-secondary fw-medium"><i class="bi bi-geo-alt-fill me-1"></i>{{ $live_match_info->map_name ?? 'TBA' }}</span>
                        </div>
                        <p class="text-accent-orange fw-bold mb-1" style="font-size:0.95rem;"><i class="bi bi-trophy-fill me-1"></i>{{ $live_match_info->league->name ?? 'Tournament Match' }}</p>
                        <h3 class="fw-bold live-match-title mb-3">{{ $live_match_info->match_name }}</h3>
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ $live_match_info->stream_link }}" target="_blank" class="btn-watch-live w-100"><i class="bi bi-play-circle-fill me-2"></i> WATCH LIVE</a>
                            </div>
                            <!-- <div class="col-6">
                                <a href="{{ url('leaderboard?league_id=' . $live_match_info->league_id . '&match_id=' . $live_match_info->id) }}"
                                   class="btn-list-standings w-100 text-decoration-none">
                                    <i class="bi bi-bar-chart-fill me-1"></i> Standings
                                </a>
                            </div> -->
                        </div>
                    </div>
                </section>
            </div>
        @endif

        <div class="{{ $live_match_info ? 'col-lg-7' : 'col-lg-12' }}">
            <section class="mb-4">
                <h5 class="section-title">UPCOMING & PAST MATCHES</h5>
                <div class="filter-tabs">
                    <a href="{{ route('dashboard', ['status' => 'upcoming']) }}" 
                       class="filter-tab {{ $current_status_filter == 'upcoming' ? 'active' : '' }}">Upcoming</a>
                    <a href="{{ route('dashboard', ['status' => 'finished']) }}" 
                       class="filter-tab {{ $current_status_filter == 'finished' ? 'active' : '' }}">Finished</a>
                </div>
        
                <div class="row">
                    @forelse ($match_list as $match)
                        @php
                            $match_css_class = $current_status_filter == 'upcoming' ? 'match-item-upcoming' : 'match-item-finished';
                            $icon_class = $current_status_filter == 'upcoming' ? 'bi-clock-fill' : 'bi-check-circle-fill';
                            $time_css_class = $current_status_filter == 'upcoming' ? '' : 'match-time-finished';
                            $is_upcoming = $current_status_filter == 'upcoming';
                        @endphp
                        
                        <div class="{{ $live_match_info ? 'col-lg-12' : 'col-lg-6' }}">
                            <div class="match-item {{ $match_css_class }}">
                                <div class="row g-0">
                                    <div class="col-7">
                                        <p class="match-league-name mb-0">
                                            <i class="bi bi-trophy me-1"></i>
                                            {{ $match->league->name ?? 'General Tournament' }}
                                        </p>
                                        <p class="match-title mb-1">{{ $match->match_name }}</p>
                                        <p class="text-secondary mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $match->map_name ?? 'TBA' }}</p>
                                        
                                        <div class="match-meta-info">
                                            <span class="meta-fee">
                                                <i class="bi bi-cash-coin"></i>{{ number_format($match->registration_fee, 0) }} Ks
                                            </span>
                                            <span class="meta-slots">
                                                <i class="bi bi-people-fill"></i>{{ $match->registrations_count }} / {{ $match->total_slots }} Slots
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-5 text-end">
                                        @if (!$is_upcoming)
                                            <p class="text-secondary mb-1" style="font-size:0.8rem;">ENDED</p>
                                        @endif
                                        <i class="bi {{ $icon_class }} text-secondary me-1"></i>
                                        <span class="match-time {{ $time_css_class }}">
                                            {{ $match->getFormattedMatchTime($current_status_filter) }}
                                        </span>
                                    </div>
                                </div>
                
                                <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                                    @if ($is_upcoming)
                                        <a href="{{ route('matches.show', ['league' => $match->league_id, 'match' => $match->id]) }}" class="btn-join-now w-100 text-decoration-none">
                                            <i class="bi bi-controller"></i> Join Now
                                        </a>
                                    @else
                                        <a href="{{ url('leaderboard?league_id=' . $match->league_id . '&match_id=' . $match->id) }}"
                                           class="btn-watch-live w-100">
                                            <i class="bi bi-bar-chart-fill"></i> View Standings
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="match-item text-center text-secondary py-4">
                                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                                No {{ $current_status_filter }} matches found.
                            </div>
                        </div>
                    @endforelse
                </div> </section>
        </div>
    </div> </x-app-layout>