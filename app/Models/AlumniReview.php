<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniReview extends Model
{
    protected $fillable = [
    'name','angkatan','position','review','photo','is_active'
];
}
