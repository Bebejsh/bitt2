<?php

namespace App\Support;

use App\Models\Post;

class PostPresenter
{
    // готовим список постов для json ответа
    public static function collection(iterable $posts): array
    {
        return collect($posts)
            ->map(fn (Post $post): array => self::make($post))
            ->values()
            ->all();
    }

    // готовим один пост для json ответа
    public static function make(Post $post): array
    {
        // если связи еще не загружены то загружаем их
        $post->loadMissing(['author', 'hashtags', 'mentionedUsers']);

        return [
            'id' => $post->id,
            'body' => $post->body,
            'created_at' => $post->created_at?->toISOString(),

            // данные автора поста
            'author' => [
                'id' => $post->author->id,
                'name' => $post->author->name,
                'nickname' => $post->author->nickname,
                'avatar_url' => $post->author->avatar_url,
            ],

            // хэштеги поста
            'hashtags' => $post->hashtags
                ->map(fn ($hashtag): array => [
                    'id' => $hashtag->id,
                    'name' => $hashtag->name,
                ])
                ->values()
                ->all(),

            // пользователи которых отметили в посте
            'mentions' => $post->mentionedUsers
                ->map(fn ($user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nickname' => $user->nickname,
                ])
                ->values()
                ->all(),
        ];
    }
}
