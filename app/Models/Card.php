<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'account_id',
        'card_number',
        'card_holder_name',
        'cvv',
        'expiry_date',
        'type',
        'status',
        'limit'
    ];

    protected $hidden = [
        'cvv'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'limit' => 'decimal:2',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
