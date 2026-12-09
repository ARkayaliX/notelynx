<?php

namespace App\Models;

use App\PaymentMethods;
use App\WithdrawalStatus;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'method_id',
        'amount',
        'status'
    ];

    protected $casts = [
        'method_id' => PaymentMethods::class,
        'status' => WithdrawalStatus::class
    ];
}
