<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbStatus extends Model
{
    protected $table = 'ppdb_status';

    protected $fillable = [
        'ppdb_user_id',
        'biodata_status',
        'berkas_status',
        'final_status',
        'note'
    ];

    public function ppdbUser()
    {
        return $this->belongsTo(PpdbUser::class, 'ppdb_user_id');
    }

    protected static function booted()
{
    static::deleting(function ($status) {

        // hapus BIODATA
        $status->ppdbUser?->biodata()?->delete();

        // hapus FILES
        $status->ppdbUser?->files()?->delete();

    });
}

}
