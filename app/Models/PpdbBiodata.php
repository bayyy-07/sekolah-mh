<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbBiodata extends Model
{
    protected $table = 'ppdb_biodata';

    protected $fillable = [
        'ppdb_user_id',
        'nama_lengkap',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'nisn',
        'tahun_lulus',
        'alamat',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'rt',
        'rw',
        'telepon',
        'nik',
        'nama_ibu',
        'no_kk'
    ];

    public function user()
    {
        return $this->belongsTo(PpdbUser::class, 'ppdb_user_id');
    }
}
