<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\Post;
use App\Support\CurrentUser;
use App\Support\PostPresenter;

class FeedController extends Controller
{
    // главная лента текущего пользователя
    public function index(): array
    {
        $currentUserId = CurrentUser::id();

        // берем id пользователей на которых подписан текущий пользователь
        $followingIds = Follow::query()
            ->where('follower_id', $currentUserId)
            ->pluck('following_id');

        // берем свои посты посты подписок и посты где меня отметили
        $posts = Post::query()
            ->with(['author', 'hashtags', 'mentionedUsers'])
            ->where(function ($query) use ($currentUserId, $followingIds): void {
                $query
                    ->where('user_id', $currentUserId)
                    ->orWhereIn('user_id', $followingIds)
                    ->orWhereHas('mentionedUsers', function ($mentionQuery) use ($currentUserId): void {
                        $mentionQuery->where('users.id', $currentUserId);
                    });
            })
            ->latest()
            ->limit(30)
            ->get();

        return [
            'title' => 'Главная лента',
            'posts' => PostPresenter::collection($posts),
        ];
    }
}
