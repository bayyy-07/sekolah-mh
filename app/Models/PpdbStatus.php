<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbStatus extends Model
{
    protected $table = 'ppdb_status';

    protected $fillable = [
        'ppdb_user_id',
        'nama_lengkap',
        'nisn',
        'biodata_status',
        'berkas_status',
        'final_status',
        'note'
    ];

    public function ppdbUser()
    {
        return $this->belongsTo(
            PpdbUser::class,
            'ppdb_user_id'
        );
    }

    protected static function booted()
    {
        static::deleting(function ($status) {

            $status->ppdbUser?->biodata()?->delete();

            $status->ppdbUser?->files()?->delete();

        });
    }
}