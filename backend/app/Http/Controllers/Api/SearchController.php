<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hashtag;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // поиск пользователей и хэштегов
    public function index(Request $request): array
    {
        // берем q из адреса api/search?q=...
        $query = trim((string) $request->query('q', ''));
        $query = ltrim($query, '@#');
        $query = mb_strtolower($query);

        // если строка пустая то ничего не ищем
        if ($query === '') {
            return [
                'users' => [],
                'hashtags' => [],
            ];
        }

        // ищем пользователей по nickname или имени
        $users = User::query()
            ->where('nickname', 'like', $query . '%')
            ->orWhere('name', 'like', '%' . $query . '%')
            ->limit(10)
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'nickname' => $user->nickname,
            ])
            ->values()
            ->all();

        // ищем хэштеги по имени
        $hashtags = Hashtag::query()
            ->where('name', 'like', $query . '%')
            ->limit(10)
            ->get()
            ->map(fn (Hashtag $hashtag): array => [
                'id' => $hashtag->id,
                'name' => $hashtag->name,
            ])
            ->values()
            ->all();

        return [
            'users' => $users,
            'hashtags' => $hashtags,
        ];
    }
}
