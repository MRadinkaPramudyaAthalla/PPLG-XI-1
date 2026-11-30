<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name',
        'student_id',
        'position',
        'is_officer',
        'officer_order',
        'photo_path',
        'instagram',
        'quote',
    ];

    protected function casts(): array
    {
        return [
            'is_officer' => 'boolean',
            'officer_order' => 'integer',
        ];
    }
}
