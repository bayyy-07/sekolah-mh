@extends('layouts.ppdb-lg')
@section('title','Cek Ulang - PPDB')

@section('content')
<div class="min-h-screen bg-white flex flex-col items-center px-4 py-6">

    {{-- Title --}}
    {{-- ================= HEADER & STEP PROGRESS ================= --}}
    <div class="w-full max-w-3xl">

        <h2 class="text-xl font-semibold text-sky-600 mb-6 flex items-center gap-2">
            <img src="{{ asset('storage/icon/list.png') }}" class="w-6" />
            Cek Ulang
        </h2>

        {{-- === STEP INDICATOR === --}}
        <div class="bg-gray-200 rounded-2xl p-4 flex items-center justify-between mb-10">

            @php 
                $steps = ['Biodata', 'Unggah Berkas', 'Cek Ulang', 'Peninjauan', 'Selesai'];
            @endphp

            @foreach ($steps as $index => $label)
                <div class="flex flex-col items-center w-full">
                    {{-- BULATAN --}}
                    <div class="
                        w-6 h-6 rounded-full flex items-center justify-center
                        {{ $index == 2 ? 'bg-sky-500 text-white' : 'bg-gray-400 text-white' }}
                    ">
                        {{ $index + 1 }}
                    </div>
                    {{-- LABEL --}}
                    <p class="text-xs mt-2 text-gray-700">{{ $label }}</p>
                </div>
            @endforeach

        </div>

    </div>

    {{-- Main Form Wrapper --}}
    <form action="{{ route('ppdb.cek-ulang.submit') }}" method="POST" class="w-full max-w-3xl">
        @csrf

        {{-- Section Title --}}
        <div class="text-sm font-semibold bg-gray-300 py-1 px-3 rounded mb-3">Info Peserta</div>

        {{-- Info Peserta --}}
        <div class="space-y-2 text-[13px]">
            <div class="border-b pb-1">NISN <span class="float-right font-semibold">{{ $biodata->nisn ?? '-' }}</span></div>
            <div class="border-b pb-1">Tahun Lulus <span class="float-right font-semibold">{{ $biodata->tahun_lulus ?? '-' }}</span></div>
        </div>

        {{-- Biodata --}}
        <div class="text-sm font-semibold bg-gray-300 py-1 px-3 rounded my-6">Biodata Siswa</div>

        <div class="space-y-2 text-[13px]">
            <div class="border-b pb-1">Nama Lengkap <span class="float-right font-semibold">{{ $biodata->nama_lengkap ?? '-' }}</span></div>
            <div class="border-b pb-1">Jenis Kelamin <span class="float-right font-semibold">{{ $biodata->gender ?? '-' }}</span></div>
            <div class="border-b pb-1">Tempat, Tanggal Lahir <span class="float-right font-semibold">{{ $biodata->tempat_lahir ?? '-' }}</span></div>
            <div class="border-b pb-1">Alamat Lengkap <span class="float-right font-semibold">{{ $biodata->alamat ?? '-' }}</span></div>
        </div>

        {{-- Data Tambahan --}}
        <div class="text-sm font-semibold bg-gray-300 py-1 px-3 rounded my-6">Data Tambahan</div>

        <div class="space-y-2 text-[13px]">
            <div class="border-b pb-1">No WA/Telpon Aktif <span class="float-right font-semibold">{{ $biodata->telepon ?? '-' }}</span></div>
            <div class="border-b pb-1">NIK <span class="float-right font-semibold">{{ $biodata->nik ?? '-' }}</span></div>
            <div class="border-b pb-1">Nama Ibu Kandung <span class="float-right font-semibold">{{ $biodata->nama_ibu ?? '-' }}</span></div>
            <div class="border-b pb-1">Nomor KK <span class="float-right font-semibold">{{ $biodata->no_kk ?? '-' }}</span></div>
        </div>

        {{-- File Upload --}}
        <div class="text-sm font-semibold bg-gray-300 py-1 px-3 rounded my-6">File Berkas Unggah</div>

        <div class="space-y-2 text-[13px]">
            @foreach([
                'kk' => 'Kartu Keluarga (KK) / Surat Keterangan Domisili',
                'rapor' => 'Rerata Nilai Rapor 5 Semester Terakhir',
                'pas_foto' => 'Pas Foto Calon Siswa'
            ] as $key => $label)
                <div class="border-b pb-1">
                    {{ $label }}
                    @if($files?->$key)
                        <a href="{{ route('ppdb.file.download', $key) }}"
                           class="text-sky-600 underline float-right font-semibold">Lihat</a>
                    @else
                        <span class="text-red-500 float-right font-semibold">Belum</span>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Warning Box --}}
        <div class="text-[11px] text-justify bg-sky-100 border border-sky-300 text-sky-800 px-4 py-3 rounded my-6 leading-tight">
            Saya yang tercantum di atas menyatakan bahwa data yang saya isikan diatas adalah benar.
            Saya menyatakan mengikuti proses PPDB SMK Al-Muhajirin dengan nomor peserta {{ $biodata->no_peserta ?? 'XXXX' }}
            serta bersedia memberikan informasi atau dokumen yang diperlukan sebagai kelengkapan.
            Jika data/dokumen tidak benar, maka saya bersedia mengikuti tindakan sesuai undang-undang yang berlaku.
        </div>

        {{-- Checkbox --}}
        <label class="flex items-center gap-2 text-[13px] mb-6">
            <input type="checkbox" required class="w-4 h-4 border-gray-400">
            Setuju dengan pernyataan diatas
        </label>

        {{-- Navigation Buttons --}}
        <div class="flex justify-between items-center text-[14px] font-medium">
            <a href="{{ route('ppdb.berkas') }}" class="text-sky-500 hover:underline">Sebelumnya</a>
            <button type="submit" class="bg-sky-500 text-white px-4 py-2 rounded">Kirim untuk Peninjauan</button>
        </div>
    </form>
</div>
@endsection
