<?php

namespace App\Services;

use App\Models\Hashtag;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PostCreator
{
    // создание поста вместе с хэштегами и отметками
    public function create(User $author, string $body): Post
    {
        // если что то сломается база откатит все назад
        return DB::transaction(function () use ($author, $body): Post {
            // создаем сам пост
            $post = $author->posts()->create([
                'body' => $body,
            ]);

            // достаем хэштеги из текста и создаем их если их нет
            $hashtagIds = collect($this->extractHashtags($body))
                ->map(function (string $name): int {
                    return Hashtag::query()->firstOrCreate([
                        'name' => $name,
                    ])->id;
                })
                ->all();

            // достаем @nickname из текста и берем id таких пользователей
            $mentionedUserIds = User::query()
                ->whereIn('nickname', $this->extractMentions($body))
                ->pluck('id')
                ->all();

            // привязываем хэштеги к посту
            $post->hashtags()->sync($hashtagIds);

            // привязываем отмеченных пользователей к посту
            $post->mentionedUsers()->sync($mentionedUserIds);

            // возвращаем пост уже с автором хэштегами и отметками
            return $post->load(['author', 'hashtags', 'mentionedUsers']);
        });
    }

    // вытаскиваем из текста все слова с #
    private function extractHashtags(string $body): array
    {
        preg_match_all('/#([\p{L}\p{N}_]+)/u', $body, $matches);

        return collect($matches[1] ?? [])
            ->map(fn (string $tag): string => mb_strtolower($tag))
            ->unique()
            ->values()
            ->all();
    }

    // вытаскиваем из текста все слова с @
    private function extractMentions(string $body): array
    {
        preg_match_all('/@([A-Za-z0-9_]+)/u', $body, $matches);

        return collect($matches[1] ?? [])
            ->map(fn (string $nickname): string => mb_strtolower($nickname))
            ->unique()
            ->values()
            ->all();
    }
}
