<?php

namespace App\Models;

use App\TicketReason;
use App\TicketStatus;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'reason_id',
        'subject',
        'description',
        'status'
    ];

    protected $casts = [
        'reason_id' => TicketReason::class,
        'status' => TicketStatus::class
    ];
}
