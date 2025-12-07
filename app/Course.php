<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
  
    protected $fillable = [
        'key', 'name', 'number_of_weeks', 'number_of_hours',
    ];

}
