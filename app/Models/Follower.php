<?php

namespace App\Models;

use App\FollowStatus;
use Illuminate\Database\Eloquent\Model;

class Follower extends Model
{
    protected $fillable = [
        'status'
    ];

    protected $casts = [
        'status' => FollowStatus::class
    ];
}
