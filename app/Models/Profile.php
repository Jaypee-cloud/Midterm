<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name', 'title', 'bio', 'hobbies', 'education', 
        'achievements', 'seminars', 'image'
    ];

    protected $casts = [
        'hobbies' => 'array',
        'education' => 'array',
        'achievements' => 'array',
        'seminars' => 'array',
    ];
}