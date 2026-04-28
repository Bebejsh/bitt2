<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    // поля которые можно заполнять через create
    protected $fillable = [
        'name',
        'nickname',
        'email',
        'password',
        'bio',
        'avatar_url',
    ];

    // эти поля не отдаем наружу
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // тут laravel сам меняет типы полей
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // у пользователя может быть много постов
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // посты где этого пользователя отметили через @nickname
    public function mentionedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'mentions', 'user_id', 'post_id')
            ->withTimestamps();
    }

    // кто подписан на этого пользователя
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    // на кого подписан этот пользователь
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }
}
