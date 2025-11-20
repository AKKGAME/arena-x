<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class League extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description', // Add 'description' here too, as your form uses it
    ];

    // ... (your existing 'matches' relationship)
    public function matches(): HasMany
    {
        return $this->hasMany(PubgMatch::class);
    }
}