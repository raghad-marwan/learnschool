<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade_Section extends Model
{
    protected $guarded = [];

   function section(){

  return $this->belongsTo(Section::class) ;

   }

}
