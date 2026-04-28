<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hashtag;
use App\Support\PostPresenter;

class HashtagController extends Controller
{
    // посты по хэштегу
    public function posts(string $tag): array
    {
        // убираем решетку если она вдруг пришла
        $tag = mb_strtolower(ltrim($tag, '#'));

        // ищем хэштег в отдельной таблице
        $hashtag = Hashtag::query()
            ->where('name', $tag)
            ->firstOrFail();

        // берем посты через связь many to many
        $posts = $hashtag
            ->posts()
            ->with(['author', 'hashtags', 'mentionedUsers'])
            ->latest('posts.created_at')
            ->limit(30)
            ->get();

        return [
            'title' => '#' . $hashtag->name,
            'hashtag' => [
                'id' => $hashtag->id,
                'name' => $hashtag->name,
            ],
            'posts' => PostPresenter::collection($posts),
        ];
    }
}
