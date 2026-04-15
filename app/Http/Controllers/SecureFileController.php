<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SecureFileController extends Controller
{
    public function download(string $type)
    {
        // Ambil user yg login di guard ppdb
        $user = Auth::guard('ppdb')->user();

        // Ambil nama file berdasarkan kolom dinamika
        $fileName = optional($user->files)->{$type};

        // Jika belum upload → 404
        if (!$fileName) {
            abort(404, 'File tidak ditemukan');
        }

        // Pastikan file benar-benar ada di storage
        if (!Storage::disk('private')->exists($fileName)) {
            abort(404, 'File tidak ditemukan di server');
        }

        // Download file
        return Storage::disk('private')->download($fileName);
    }
}
