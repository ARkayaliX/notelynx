<?php

namespace App\Models;

use App\ArticleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Article extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'user_id',
        'title',
        'photo',
        'content',
        'status',
    ];

    protected $casts = [
        'status' => ArticleStatus::class
    ];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function author()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
