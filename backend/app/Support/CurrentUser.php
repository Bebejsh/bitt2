<?php

namespace App\Support;

use App\Models\User;

class CurrentUser
{
    // получаем id текущего пользователя из настроек
    public static function id(): int
    {
        return (int) config('bitter.current_user_id', 1);
    }

    // получаем самого пользователя из базы
    public static function user(): User
    {
        return User::query()->findOrFail(self::id());
    }
}
