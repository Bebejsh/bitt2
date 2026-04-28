<?php

// настройки именно для проекта bitter
return [
    // id текущего пользователя берем из backend .env
    // смена пользователя через 1 2 3 4 5 6
    // чекаем через curl http://127.0.0.1:8000/api/me
    'current_user_id' => (int) env('BITTER_CURRENT_USER_ID', 1),
];
