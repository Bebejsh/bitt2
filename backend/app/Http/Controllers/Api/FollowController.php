<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use App\Support\CurrentUser;
use App\Support\UserPresenter;
use Illuminate\Http\JsonResponse;

class FollowController extends Controller
{
    // подписаться на пользователя
    public function follow(string $nickname): JsonResponse
    {
        $currentUserId = CurrentUser::id();

        // ищем пользователя на которого подписываемся
        $user = User::query()
            ->where('nickname', mb_strtolower($nickname))
            ->firstOrFail();

        // чекаем на самого себя подписаться нельзя
        if ($user->id === $currentUserId) {
            return response()->json([
                'message' => 'Нельзя подписаться на самого себя',
            ], 422);
        }

        // создаем подписку если ее еще нет
        Follow::query()->firstOrCreate([
            'follower_id' => $currentUserId,
            'following_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Подписка добавлена',
            'user' => UserPresenter::make($user, $currentUserId),
        ]);
    }

    // отписаться от пользователя
    public function unfollow(string $nickname): JsonResponse
    {
        $currentUserId = CurrentUser::id();

        // ищем пользователя от которого отписываемся
        $user = User::query()
            ->where('nickname', mb_strtolower($nickname))
            ->firstOrFail();

        // удаляем подписку
        Follow::query()
            ->where('follower_id', $currentUserId)
            ->where('following_id', $user->id)
            ->delete();

        return response()->json([
            'message' => 'Подписка удалена',
            'user' => UserPresenter::make($user, $currentUserId),
        ]);
    }
}
