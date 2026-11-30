<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassProfile extends Model
{
    protected $fillable = [
        'class_name',
        'academic_year',
        'homeroom_teacher',
        'motto',
        'description',
        'logo_path',
        'banner_path',
    ];
}
