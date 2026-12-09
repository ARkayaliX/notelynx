<?php

namespace App\Models;

use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'description',
        'status'
    ];

    protected $casts = [
        'type' => TransactionType::class,
        'status' => TransactionStatus::class
    ];
}
