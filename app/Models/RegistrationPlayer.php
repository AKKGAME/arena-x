<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationPlayer extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_registration_id', 'ign', 'pubg_id',
    ];

    public function teamRegistration(): BelongsTo
    {
        return $this->belongsTo(TeamRegistration::class);
    }
}