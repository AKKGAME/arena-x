<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PubgMatch extends Model
{
    use HasFactory;

    protected $table = 'pubg_matches';

    protected $fillable = [
        'league_id',
        'match_name',
        'map_name',
        'stream_link',
        'match_time',
        'status',
        'registration_fee',
        'total_slots',
    ];

    protected $casts = [
        'match_time' => 'datetime',
    ];

    protected function statusText(): Attribute
    {
        return Attribute::make(
            get: function () {
                $status = strtolower($this->status);
                if ($status === 'live') return 'LIVE NOW';
                if ($status === 'finished') return 'MATCH ENDED';
                return 'UPCOMING';
            },
        );
    }

    protected function statusClass(): Attribute
    {
        return Attribute::make(
            get: function () {
                $status = strtolower($this->status);
                if ($status === 'live') return 'status-live';
                if ($status === 'finished') return 'status-finished';
                return 'status-upcoming';
            },
        );
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class, 'league_id');
    }

    // PHP က formatMatchTime() function
    public function getFormattedMatchTime(string $filter): string
    {
        if ($filter === 'upcoming') {
            $now = Carbon::now();
            if ($this->match_time->isPast() || $now->diffInMinutes($this->match_time) < 1) {
                 return "Starting soon...";
            }

            $interval = $now->diff($this->match_time);

            if ($interval->days > 0) {
                return $this->match_time->format('M d, H:i');
            } elseif ($interval->h > 0 || $interval->i > 0) {
                return 'Starts in ' . $interval->format('%h hr %i min');
            } else {
                return "Starting soon...";
            }
        } else {
            return $this->match_time->format('M d, H:i');
        }
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(TeamRegistration::class);
    }
    
    public function teamRegistrations(): HasMany
    {
        return $this->hasMany(TeamRegistration::class);
    }

}