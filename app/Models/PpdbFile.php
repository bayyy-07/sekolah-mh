<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbFile extends Model
{
    protected $table = 'ppdb_files';

    protected $fillable = [
        'ppdb_user_id',
        'kk',
        'rapor',
        'pas_foto',
        'lainnya'
    ];

    public function user()
    {
        return $this->belongsTo(PpdbUser::class, 'ppdb_user_id');
    }
}

