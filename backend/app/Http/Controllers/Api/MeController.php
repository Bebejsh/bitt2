<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CurrentUser;
use App\Support\UserPresenter;

class MeController extends Controller
{
    // текущий пользователь для шапки сайта
    public function show(): array
    {
        $user = CurrentUser::user();

        return [
            'user' => UserPresenter::make($user, CurrentUser::id()),
        ];
    }
}
