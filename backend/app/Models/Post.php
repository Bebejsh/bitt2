<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    // поля которые можно заполнить при создании поста
    protected $fillable = [
        'user_id',
        'body',
    ];

    // автор поста
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // хэштеги поста
    public function hashtags(): BelongsToMany
    {
        return $this->belongsToMany(Hashtag::class)
            ->withTimestamps();
    }

    // пользователи которых отметили в посте через @nickname
    public function mentionedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentions', 'post_id', 'user_id')
            ->withTimestamps();
    }
}
