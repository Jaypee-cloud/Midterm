<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name', 'title', 'bio', 'hobbies', 'education', 
        'achievements', 'seminars', 'image'
    ];

    // Since hobbies, education, etc., are arrays, tell Laravel to cast them as JSON/Arrays
    protected $casts = [
        'hobbies' => 'array',
        'education' => 'array',
        'achievements' => 'array',
        'seminars' => 'array',
    ];
}