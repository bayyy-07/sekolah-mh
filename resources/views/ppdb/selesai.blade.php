@extends('layouts.ppdb-lg')
@section('title','Selesai - PPDB')
@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-xl font-semibold text-sky-600 mb-6 flex items-center gap-2">
            <img src="{{ asset('storage/icon/list.png') }}" class="w-6" />
            Selesai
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
                        {{ $index == 4 ? 'bg-sky-500 text-white' : 'bg-gray-400 text-white' }}
                    ">
                        {{ $index + 1 }}
                    </div>
                    {{-- LABEL --}}
                    <p class="text-xs mt-2 text-gray-700">{{ $label }}</p>
                </div>
            @endforeach

        </div>

    </div>
    <div class="bg-white p-6 rounded shadow text-center">
        <h2 class="text-2xl font-bold text-green-600 mb-4">Pendaftaran Selesai</h2>
        <p>Terima kasih. Pendaftaran Anda telah disetujui. Silakan cek pengumuman untuk informasi lebih lanjut.</p>
        <a href="{{ route('ppdb.cetak.bukti') }}" 
   class="mt-6 inline-block bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-lg"
   target="_blank">
   Cetak Bukti Pendaftaran
</a>

    </div>
</div>
@endsection
