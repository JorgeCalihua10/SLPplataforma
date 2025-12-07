<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
     'id', 'full_name', 'academic_profile', 'rfc', 'address', 'phone', 'date_of_birth', 'key', 'mode',
    ];
}
