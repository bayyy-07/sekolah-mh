<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PpdbBiodata;
use App\Models\PpdbStatus;

class PpdbBiodataController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb');
    }

    public function form()
    {
        $user = Auth::guard('ppdb')->user();
        $biodata = $user->biodata;
        $bgImagePPDB = 'SMK_AM.png';

        return view('ppdb.dashboard', compact(
            'user',
            'biodata',
            'bgImagePPDB'
        ));
    }


    public function submit(Request $request)
    {
        $user = Auth::guard('ppdb')->user();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',

            'nisn' => 'nullable|string|max:50',
            'tahun_lulus' => 'nullable|digits:4',

            'alamat' => 'nullable|string',
            'provinsi' => 'nullable|string',
            'kota' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kelurahan' => 'nullable|string',

            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',

            'telepon' => 'nullable|string|max:20',
            'nik' => 'nullable|string|max:30',

            'nama_ibu' => 'nullable|string|max:255',
            'no_kk' => 'nullable|string|max:50',
        ]);


        // SIMPAN / UPDATE BIODATA
        PpdbBiodata::updateOrCreate(
            [
                'ppdb_user_id' => $user->id
            ],
            array_merge(
                $validated,
                [
                    'ppdb_user_id' => $user->id
                ]
            )
        );


        // BUAT STATUS JIKA BELUM ADA
        $status = PpdbStatus::firstOrCreate(
            [
                'ppdb_user_id' => $user->id
            ],
            [
                'nama_lengkap' => $validated['nama_lengkap'],
                'nisn' => $validated['nisn'] ?? null,
                'biodata_status' => 'pending',
                'berkas_status' => 'pending',
                'final_status' => 'pending',
            ]
        );


        // Jika sebelumnya ditolak admin,
        // setelah diperbaiki kembali menjadi pending
        if ($status->biodata_status === 'rejected') {

            $status->update([
                'biodata_status' => 'pending'
            ]);

        }


        return redirect()
            ->route('ppdb.berkas')
            ->with(
                'success',
                'Biodata berhasil disimpan. Silakan lanjut unggah berkas.'
            );
    }
}