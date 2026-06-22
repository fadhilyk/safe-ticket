<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'ticket_id',
        'buyer_id',
        'payment_proof',
        'payment_status',
        'escrow_status',
        'transaction_status',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function scopePendingVerification($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeWaitingConfirmation($query)
    {
        return $query->where('transaction_status', 'waiting_confirmation');
    }
}
