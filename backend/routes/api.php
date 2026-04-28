<?php

use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\HashtagController;
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// текущий пользователь для шапки
Route::get('/me', [MeController::class, 'show']);

// главная лента
Route::get('/feed', [FeedController::class, 'index']);

// создание поста
Route::post('/posts', [PostController::class, 'store']);

// профиль пользователя
Route::get('/users/{nickname}', [UserController::class, 'show']);

// посты пользователя и посты где его отметили
Route::get('/users/{nickname}/posts', [UserController::class, 'posts']);

// посты по хэштегу
Route::get('/hashtags/{tag}/posts', [HashtagController::class, 'posts']);

// поиск пользователей и хэштегов
Route::get('/search', [SearchController::class, 'index']);

// подписка и отписка
Route::post('/users/{nickname}/follow', [FollowController::class, 'follow']);
Route::delete('/users/{nickname}/follow', [FollowController::class, 'unfollow']);
