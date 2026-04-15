@extends('layouts.ppdb-lg')
@section('title','Peninjauan - PPDB')
@section('content')
<div class="max-w-3xl mx-auto py-8">
    {{-- ================= HEADER & STEP PROGRESS ================= --}}
    <div class="w-full max-w-3xl">

        <h2 class="text-xl font-semibold text-sky-600 mb-6 flex items-center gap-2">
            <img src="{{ asset('storage/icon/list.png') }}" class="w-6" />
            Status Peninjauan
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
                        {{ $index == 3 ? 'bg-sky-500 text-white' : 'bg-gray-400 text-white' }}
                    ">
                        {{ $index + 1 }}
                    </div>
                    {{-- LABEL --}}
                    <p class="text-xs mt-2 text-gray-700">{{ $label }}</p>
                </div>
            @endforeach

        </div>

    </div>

    <div class="bg-white p-6 rounded shadow">
        <p><strong>Status Biodata:</strong> {{ ucfirst($status->biodata_status ?? 'pending') }}</p>
        <p><strong>Status Berkas:</strong> {{ ucfirst($status->berkas_status ?? 'pending') }}</p>
        <p class="mt-4"><strong>Keputusan Akhir:</strong>
            @if($status->final_status == 'approved')
                <span class="text-green-600 font-bold">Lolos</span>
            @elseif($status->final_status == 'rejected')
                <span class="text-red-600 font-bold">Tidak Lolos</span>
            @else
                <span class="text-yellow-600 font-bold">Sedang Ditinjau</span>
            @endif
        </p>

        @if($status->note)
            <div class="mt-4 p-3 bg-red-50 border border-red-200 text-red-700">
                <strong>Catatan Admin:</strong>
                <p>{{ $status->note }}</p>
            </div>
        @endif

        <div class="mt-6">
            @if($status->berkas_status === 'rejected' || $status->biodata_status === 'rejected')
                <a href="{{ route('ppdb.cek-ulang') }}" class="bg-red-500 text-white px-4 py-2 rounded">Perbaiki Data</a>
            @elseif($status->final_status === 'approved')
                <a href="{{ route('ppdb.selesai') }}" class="bg-green-500 text-white px-4 py-2 rounded">Selesai</a>
            @else
                <p class="text-sm text-gray-600">Silakan tunggu hasil peninjauan dari admin.</p>
            @endif
        </div>
    </div>
</div>
@endsection
