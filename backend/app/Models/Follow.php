<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    // у этой таблицы нет обычного id
    public $incrementing = false;

    // кто на кого подписался
    protected $fillable = [
        'follower_id',
        'following_id',
    ];
}
