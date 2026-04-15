@extends('layouts.ppdb-lg')
@section('title','Unggah Berkas - PPDB')
@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-sky-600 font-semibold mb-6">Unggah Berkas Anda</h2>

    <form action="{{ route('ppdb.berkas.submit') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf

        @php
            // pastikan hanya satu record
            $file = $files instanceof \Illuminate\Support\Collection ? $files->first() : $files;
        @endphp
        <div class="bg-gray-200 rounded-2xl p-4 flex items-center justify-between mb-10">

            @php 
                $steps = ['Biodata', 'Unggah Berkas', 'Cek Ulang', 'Peninjauan', 'Selesai'];
            @endphp

            @foreach ($steps as $index => $label)
                <div class="flex flex-col items-center w-full">
                    <div class="
                        w-6 h-6 rounded-full flex items-center justify-center
                        {{ $index == 1 ? 'bg-sky-500 text-white' : 'bg-gray-400 text-white' }}
                    ">
                        {{ $index + 1 }}
                    </div>
                    <p class="text-xs mt-2 text-gray-700">{{ $label }}</p>
                </div>
            @endforeach

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

            <!-- KK -->
            <div class="border border-gray-200 p-4 rounded text-center">
                <label class="block mb-2 font-semibold">Kartu Keluarga (KK)</label>
                <input type="file" name="kk" accept=".pdf,image/*" class="mx-auto" />
                <p class="text-xs text-gray-500 mt-2">Maks 200 KB</p>

                @if($file?->kk)
                    <a href="{{ route('ppdb.file.download','kk') }}" target="_blank" class="text-sm text-sky-600 block mt-2">
                        Lihat yang diunggah
                    </a>
                @endif
            </div>

            <!-- RAPOR -->
            <div class="border border-gray-200 p-4 rounded text-center">
                <label class="block mb-2 font-semibold">Rapor (terakhir)</label>
                <input type="file" name="rapor" accept=".pdf,image/*" class="mx-auto" />
                <p class="text-xs text-gray-500 mt-2">Maks 200 KB</p>

                @if($file?->rapor)
                    <a href="{{ route('ppdb.file.download','rapor') }}" target="_blank" class="text-sm text-sky-600 block mt-2">
                        Lihat yang diunggah
                    </a>
                @endif
            </div>

            <!-- FOTO -->
            <div class="border border-gray-200 p-4 rounded text-center">
                <label class="block mb-2 font-semibold">Pas Foto</label>
                <input type="file" name="pas_foto" accept="image/*" class="mx-auto" />
                <p class="text-xs text-gray-500 mt-2">Maks 200 KB</p>

                @if($file?->pas_foto)
                    <a href="{{ route('ppdb.file.download','pas_foto') }}" target="_blank" class="text-sm text-sky-600 block mt-2">
                        Lihat yang diunggah
                    </a>
                @endif
            </div>

        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('ppdb.dashboard') }}" class="text-gray-600">Sebelumnya</a>
            <button type="submit" class="bg-sky-500 text-white px-4 py-2 rounded">Lanjutkan</button>
        </div>

    </form>
</div>
@endsection
