<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'guest_email',
        'abby_quote_id',
        'reference_number',
        'total_amount',
        'status',
        'configuration_data',
        'valid_until',
        'signature_path',
        'signed_at'
    ];

    protected $casts = [
        'status' => QuoteStatus::class,
        'configuration_data' => 'array',
        'valid_until' => 'datetime',
        'total_amount' => 'decimal:2',
        'signed_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // Helper pour savoir si c'est un prospect ou un client
    public function getEmailAttribute()
    {
        return $this->user ? $this->user->email : $this->guest_email;
    }
}