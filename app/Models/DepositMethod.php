<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepositMethod extends Model
{
    protected $fillable = [
        'name',
        'instructions',
        'account_details',
        'is_active'
    ];

    protected $casts = [
        'account_details' => 'array',
        'is_active' => 'boolean'
    ];
}
