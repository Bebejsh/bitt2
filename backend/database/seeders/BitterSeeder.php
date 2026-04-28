<?php

namespace Database\Seeders;

use App\Models\Follow;
use App\Models\User;
use App\Services\PostCreator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BitterSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Bebejsh',
                'nickname' => 'bebejsh',
                'email' => 'bebejsh@example.com',
                'bio' => 'Текущий пользователь Bitter. Пишу микропосты, тестирую Laravel API и Nuxt frontend.',
            ],
            [
                'name' => 'Валера',
                'nickname' => 'valera',
                'email' => 'valera@example.com',
                'bio' => 'Люблю backend, базы данных и короткие посты.',
            ],
            [
                'name' => 'Гена',
                'nickname' => 'gena',
                'email' => 'gena@example.com',
                'bio' => 'Пишу про Laravel, архитектуру и чистый код.',
            ],
            [
                'name' => 'Влад',
                'nickname' => 'vlad',
                'email' => 'vlad@example.com',
                'bio' => 'Frontend-разработчик, Vue и Nuxt.',
            ],
            [
                'name' => 'Света',
                'nickname' => 'sveta',
                'email' => 'sveta@example.com',
                'bio' => 'Делаю интерфейсы и люблю простые компоненты.',
            ],
            [
                'name' => 'Маша',
                'nickname' => 'masha',
                'email' => 'masha@example.com',
                'bio' => 'Пишу заметки про продукт, дизайн и команды.',
            ],
        ];

        $createdUsers = collect();

        foreach ($users as $userData) {
            $createdUsers->put($userData['nickname'], User::query()->create([
                ...$userData,
                'password' => Hash::make('password'),
            ]));
        }

        Follow::query()->create([
            'follower_id' => $createdUsers['bebejsh']->id,
            'following_id' => $createdUsers['valera']->id,
        ]);

        Follow::query()->create([
            'follower_id' => $createdUsers['bebejsh']->id,
            'following_id' => $createdUsers['gena']->id,
        ]);

        Follow::query()->create([
            'follower_id' => $createdUsers['bebejsh']->id,
            'following_id' => $createdUsers['sveta']->id,
        ]);

        Follow::query()->create([
            'follower_id' => $createdUsers['valera']->id,
            'following_id' => $createdUsers['bebejsh']->id,
        ]);

        $postCreator = app(PostCreator::class);

        $postCreator->create(
            $createdUsers['bebejsh'],
            'Первый пост в Bitter. Проверяем #laravel, #nuxt и упоминание @valera'
        );

        $postCreator->create(
            $createdUsers['valera'],
            'Сегодня разбирал API для микроблогов. @bebejsh посмотри потом #backend'
        );

        $postCreator->create(
            $createdUsers['gena'],
            'Many-to-Many для постов и хэштегов — нормальное решение, если не хотим искать по тексту. #laravel #database'
        );

        $postCreator->create(
            $createdUsers['vlad'],
            'На фронте главное не копипастить карточки постов. Нужны PostList и PostCard. #vue #nuxt'
        );

        $postCreator->create(
            $createdUsers['sveta'],
            '@bebejsh компонент формы лучше держать отдельно от списка постов. #frontend'
        );

        $postCreator->create(
            $createdUsers['masha'],
            'Минимальный микроблог уже похож на продукт: профиль, лента, поиск, хэштеги. #продукт #friends'
        );

        $postCreator->create(
            $createdUsers['valera'],
            'Если сервис вырастет, отдельные таблицы mentions и hashtags очень помогут. #architecture'
        );

        $postCreator->create(
            $createdUsers['bebejsh'],
            'Добавил тестовые данные и проверяю переходы по @gena и #friends'
        );
    }
}
