<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'album',
        'image_path',
        'event_date',
        'caption',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }
}
