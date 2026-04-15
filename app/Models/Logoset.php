<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logoset extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'is_published',
        'published_at',
    ];

     protected $casts = [
        'published_at' => 'datetime',
    ];
}
