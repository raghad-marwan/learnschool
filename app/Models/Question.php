<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
protected $guarded = [];


    function options()
    {
        return $this->hasMany(Option::class);
    }
    function correctAnswer()
    {

        return $this->hasOne(CorrectAnswer::class);
    }

}
