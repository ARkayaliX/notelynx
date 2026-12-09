<?php

namespace App\Models;

use App\MuteStatus;
use Illuminate\Database\Eloquent\Model;

class Mute extends Model
{
    protected $fillable = [
        'status'
    ];

    protected $casts = [
        'status' => MuteStatus::class
    ];

    public function muted()
    {
        return $this->belongsTo(User::class, 'muted_id');
    }
}
