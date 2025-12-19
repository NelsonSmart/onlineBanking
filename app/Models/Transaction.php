<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'account_id',
        'reference',
        'amount',
        'type',
        'status',
        'description',
        'recipient_name',
        'recipient_account',
        'sender_name',
        'sender_account',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }
}
