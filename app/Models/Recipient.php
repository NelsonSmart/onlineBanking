<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'account_number',
        'bank_name',
        'bank_code',
        'type'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
