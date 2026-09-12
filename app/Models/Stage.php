<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stage extends Model
{
    use HasFactory;


    protected  $guarded = [];

  public static function getIdByTag($tag)
    {
        $stage = self::query()->where('tag', $tag)->first();
        return  $stage->id;
    }

    public static function getIdByTage($tag)
    {
        return self::getIdByTag($tag);
    }
}
