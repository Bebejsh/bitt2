<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PostCreator;
use App\Support\CurrentUser;
use App\Support\PostPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // создание нового поста
    public function store(Request $request, PostCreator $postCreator): JsonResponse
    {
        // проверяем что текст есть и он не длиннее 280 символов
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:280'],
        ]);

        // создаем пост от имени текущего пользователя
        $post = $postCreator->create(CurrentUser::user(), $validated['body']);

        return response()->json([
            'message' => 'Пост создан',
            'post' => PostPresenter::make($post),
        ], 201);
    }
}
