<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;


class PpdbUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'ppdb_users';

    protected $fillable = [
        'nama', 'email', 'gender', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function biodata()
{
    return $this->hasOne(PpdbBiodata::class, 'ppdb_user_id');
}


public function files()
{
    return $this->hasOne(PpdbFile::class, 'ppdb_user_id');
}

public function status()
{
    return $this->hasOne(PpdbStatus::class, 'ppdb_user_id');
}

// NO REGISTER

protected static function booted()
{
    static::creating(function ($user) {

        if ($user->no_registrasi === null) {

            $year = now()->year;

            $lastNumber = DB::table('ppdb_users')
                ->whereYear('created_at', $year)
                ->lockForUpdate()
                ->count() + 1;

            $user->no_registrasi = sprintf(
                'PPDB-%s-%06d',
                $year,
                $lastNumber
            );
        }
    });
}


}
