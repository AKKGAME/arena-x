<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'pubg_match_id', 'user_id', 'slot_id', 'team_name', 'status', 'captain_contact',
    ];

    // ဒီ registration က ဘယ်ပွဲ အတွက်လဲ
    public function pubgMatch(): BelongsTo
    {
        return $this->belongsTo(PubgMatch::class);
    }

    // ဒီ registration မှာ player ဘယ်နှယောက် ရှိလဲ
    public function players(): HasMany
    {
        return $this->hasMany(RegistrationPlayer::class);
    }

    // ဒီ registration ကို ဘယ် user က လုပ်ခဲ့တာလဲ
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}