<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use App\Support\CurrentUser;
use App\Support\PostPresenter;
use App\Support\UserPresenter;

class UserController extends Controller
{
    // информация о пользователе по nickname
    public function show(string $nickname): array
    {
        $user = User::query()
            ->where('nickname', mb_strtolower($nickname))
            ->firstOrFail();

        return [
            'user' => UserPresenter::make($user, CurrentUser::id()),
        ];
    }

    // посты пользователя и посты где его отметили
    public function posts(string $nickname): array
    {
        $user = User::query()
            ->where('nickname', mb_strtolower($nickname))
            ->firstOrFail();

        $posts = Post::query()
            ->with(['author', 'hashtags', 'mentionedUsers'])
            ->where(function ($query) use ($user): void {
                $query
                    ->where('user_id', $user->id)
                    ->orWhereHas('mentionedUsers', function ($mentionQuery) use ($user): void {
                        $mentionQuery->where('users.id', $user->id);
                    });
            })
            ->latest()
            ->limit(30)
            ->get();

        return [
            'title' => '@' . $user->nickname,
            'posts' => PostPresenter::collection($posts),
        ];
    }
}
