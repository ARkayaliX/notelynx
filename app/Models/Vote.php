<?php

namespace App\Models;

use App\VoteStatus;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    // protected $fillable = [
    //     'support_amount'
    // ];

    protected $casts = [
        'status' => VoteStatus::class
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
