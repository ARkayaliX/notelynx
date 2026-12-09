<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAddress extends Model
{
    protected $casts = [
        'addresses' => 'array'
    ];
}
