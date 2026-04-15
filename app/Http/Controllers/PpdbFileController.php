<?php

namespace App\Http\Controllers;

use App\Models\Logoset;
use App\Models\PpdbFile;
use App\Models\PpdbStatus;
use App\Models\PpdbUser;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PpdbFileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb');
    }

    public function form()
    {
        $user = Auth::guard('ppdb')->user();
        $files = $user->files;

        return view('ppdb.berkas', compact('user','files'));
    }


    public function submit(Request $request)
    {
        $user = Auth::guard('ppdb')->user();

        $validated = $request->validate([
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'rapor' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'pas_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:1024',
        ]);

        $record = PpdbFile::firstOrNew(['ppdb_user_id' => $user->id]);
        $data = [];

        // ===== FILE KK =====
        if ($request->hasFile('kk')) {
            if ($record->kk && Storage::disk('private')->exists($record->kk)) {
                Storage::disk('private')->delete($record->kk);
            }
            $data['kk'] = $request->file('kk')->store("ppdb/{$user->id}/kk", 'private');
        }

        // ===== FILE RAPOR =====
        if ($request->hasFile('rapor')) {
            if ($record->rapor && Storage::disk('private')->exists($record->rapor)) {
                Storage::disk('private')->delete($record->rapor);
            }
            $data['rapor'] = $request->file('rapor')->store("ppdb/{$user->id}/rapor", 'private');
        }

        // ===== FILE PAS FOTO =====
        if ($request->hasFile('pas_foto')) {
            if ($record->pas_foto && Storage::disk('private')->exists($record->pas_foto)) {
                Storage::disk('private')->delete($record->pas_foto);
            }
            $data['pas_foto'] = $request->file('pas_foto')->store("ppdb/{$user->id}/pas_foto", 'private');
        }

        $record->fill($data)->save();
        

        // =======================================================
        // STATUS — tidak boleh mengubah keputusan verifikasi admin
        // =======================================================
        $status = PpdbStatus::firstOrCreate(
            ['ppdb_user_id' => $user->id],
            ['berkas_status' => 'pending'] // hanya upload pertama (jika belum ada status)
        );
        // kalau biodata ditolak admin, lalu siswa memperbaiki → back to pending
        if ($status->berkas_status === 'rejected') {
            $status->update(['berkas_status' => 'pending']);
        }


        return redirect()->route('ppdb.cek-ulang')
            ->with('success', 'Berkas berhasil diunggah.');
    }


    public function cetakBukti()
{
    $user = Auth::guard('ppdb')->user();

    // ambil data lengkap: user + biodata + file
    $data = PpdbUser::with(['biodata', 'files'])
        ->where('id', $user->id)
        ->firstOrFail();

    $logoset = Logoset::first();

    $pdf = Pdf::loadView('ppdb.pdf.bukti', compact('data','logoset'))
              ->setPaper('A4','portrait');

    return $pdf->download('bukti-pendaftaran-' . $data->nama . '.pdf');
}


}
