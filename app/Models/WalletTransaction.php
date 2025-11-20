<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'amount', 'payment_method', 
        'phone_number', 'transaction_id', 'receipt_image', 
        'status', 'admin_note'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}