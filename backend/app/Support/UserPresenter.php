<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserPresenter
{
    // готовим пользователя для json ответа
    public static function make(User $user, ?int $currentUserId = null): array
    {
        // если id не передали берем текущего пользователя
        $currentUserId ??= CurrentUser::id();

        // считаем посты подписчиков и подписки
        $user->loadCount(['posts', 'followers', 'following']);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'nickname' => $user->nickname,
            'bio' => $user->bio,
            'avatar_url' => $user->avatar_url,
            'posts_count' => $user->posts_count,
            'followers_count' => $user->followers_count,
            'following_count' => $user->following_count,

            // чекаем это мой профиль или нет
            'is_me' => $user->id === $currentUserId,

            // подписан ли текущий пользователь на этот профиль
            'is_followed_by_current_user' => $user->id !== $currentUserId
                && DB::table('follows')
                    ->where('follower_id', $currentUserId)
                    ->where('following_id', $user->id)
                    ->exists(),
        ];
    }
}
