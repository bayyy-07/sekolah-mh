@extends('layouts.ppdb')

@section('content')

{{-- ================= HERO SECTION ================= --}}
@php
    $background = asset('storage/background/' . ($bgImagePPDB ?? 'SMK_AM.png'));
    $componentAwan = asset('storage/background/' . ($bgAwan ?? 'awan.png'));
    $componentAwan2 = asset('storage/background/' . ($bgAwan2 ?? 'awan2.png'));



@endphp

<section class="relative w-full flex flex-col justify-center items-center text-center text-white overflow-hidden">

    {{-- ===== Background Utama ===== --}}
    <div 
        class="absolute inset-0 bg-center bg-no-repeat bg-cover"
        style="background-image: url('{{ $background }}');">
    </div>

    {{-- ===== Layer Awan Kiri (bergerak ke kiri) ===== --}}
    <div 
        class="absolute top-0 left-0 w-full h-44 bg-repeat-x opacity-80"
        style="background-image: url('{{ $componentAwan2 }}');
               background-size: contain;
               animation: awanGerakKiri 120s linear infinite;">
    </div>

    {{-- ===== Layer Awan Kanan (bergerak ke kanan) ===== --}}
    <div 
        class="absolute top-0 left-0 w-full h-40 bg-repeat-x opacity-40"
        style="background-image: url('{{ $componentAwan}}');
               background-size: contain;
               animation: awanGerakKanan 110s linear infinite;">
    </div>

    {{-- ===== Overlay Gelap ===== --}}
    <div class="absolute inset-0 bg-black/50"></div>

    {{-- ===== Konten Hero ===== --}}
    <div class="relative z-10 px-4 sm:px-8 md:px-12 flex flex-col items-center justify-top  h-[80vh] mt-32">
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-bold mb-4 drop-shadow-lg">
            Selamat Datang di
        </h1>
        <h1 class="text-sky-400 text-3xl sm:text-5xl md:text-6xl font-bold mb-4 drop-shadow-lg">
            SMK Islam Al-Muhajirin
        </h1>
        <p class="text-base sm:text-xl md:text-2xl mb-6 font-medium drop-shadow-md">
            Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027
        </p>
        
    </div>

   
</section>

{{-- ================= SYARAT PENDAFTARAN ================= --}}
<section class="max-w-5xl mx-auto py-12 px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-center mb-3">Syarat Pendaftaran</h2>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
        Berikut ini persyaratan pendaftaran peserta didik baru (PPDB) pada SMK Islam Al-Muhajirin, 
        bagi calon siswa baru silakan pahami persyaratannya.
    </p>

    <div class="bg-white border border-gray-200 shadow-md rounded-2xl p-6 md:p-8">
        <ol class="list-decimal list-inside space-y-2 text-gray-800 leading-relaxed">
            <li>Umur Maksimal 21 Tahun saat Pendaftaran</li>
            <li>Membuat Account Pendaftaran Siswa Baru</li>
            <li>Silakan cek notifikasi pada e-mail yang digunakan pada saat pembuatan account</li>
            <li>Silakan login untuk mengisi form pendaftaran</li>
            <li>Cetak formulir Pendaftaran</li>
            <li>Membayar Uang Pendaftaran/Yayasan Perguruan Pembda Nias</li>
            <li>Fotokopi Ijazah/SKL (Teraligalisir)</li>
            <li>Surat Keterangan Berkelakuan Baik dari Sekolah Asal</li>
            <li>Pasfoto Hitam Putih Ukuran 3 x 4 cm 2 lembar</li>
            <li>Fotokopi Kartu Keluarga, Akta Lahir, masing-masing 1 lembar</li>
        </ol>

        <p class="mt-5 text-gray-700 text-sm md:text-base">
            <span class="font-semibold">Catatan:</span> Semua dokumen di atas disatukan dalam map berwarna sesuai 
            dengan jurusan yang dipilih kemudian dokumen tersebut diserahkan ke panitia PPDB.
        </p>
    </div>
</section>

{{-- ================= JADWAL PENDAFTARAN ================= --}}
<section class="max-w-5xl mx-auto py-12 px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-center mb-3">
        Jadwal Pelaksanaan
    </h2>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
        Berikut ini jadwal pelaksanaan pendaftaran peserta didik baru (PPDB) pada SMK Islam Al-Muhajirin,
        bagi calon siswa baru silakan dipahami jadwal berikut.
    </p>

    <div class="bg-white border border-gray-200 shadow-md rounded-2xl p-6 md:p-8 overflow-x-auto">
        <table class="w-full text-left min-w-[600px]">
            <thead>
                <tr>
                    <th class="text-lg md:text-xl font-bold pb-4"></th>
                    <th class="text-gray-600 pb-4">Kegiatan</th>
                    <th class="text-gray-600 pb-4">Hari/Tanggal</th>
                    <th class="text-gray-600 pb-4">Lokasi</th>
                </tr>
            </thead>

            <tbody>
    <tr class="align-top">
        <td rowspan="3"
            class="font-bold text-gray-800 text-lg md:text-xl pr-6">
            <div class="flex items-center gap-3">
                Gelombang 
                <span class="bg-sky-500 text-white font-bold w-10 h-10 
                inline-flex items-center justify-center rounded-md shadow-md 
                text-lg -rotate-12">
                    1
                </span>
            </div>
        </td>

        <td class="pb-4 font-medium">
            <span class="inline-flex items-center gap-2">
                <span class="w-3 h-3 bg-sky-500 rounded-full"></span>
                Proses Pendaftaran
            </span>
        </td>

        <td class="pb-4 whitespace-nowrap">16–18 Desember</td>
        <td class="pb-4 whitespace-nowrap">Online</td>
    </tr>

    <tr class="align-top">
        <td class="pb-4 font-medium">
            <span class="inline-flex items-center gap-2">
                <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                Proses Seleksi
            </span>
        </td>

        <td class="pb-4 whitespace-nowrap">19–21 Desember</td>
        <td class="pb-4 whitespace-nowrap">Offline</td>
    </tr>

    <tr class="align-top">
        <td class="pb-2 font-medium">
            <span class="inline-flex items-center gap-2">
                <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                Daftar Ulang
            </span>
        </td>

        <td class="pb-2 whitespace-nowrap">22–23 Desember</td>
        <td class="pb-2 whitespace-nowrap">Offline</td>
    </tr>
</tbody>

        </table>
    </div>
</section>


{{-- ================= ALUR PENDAFTARAN ================= --}}
<section class="py-16 bg-white">
    <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-900 mb-2">
        Alur Pendaftaran
    </h2>
    <div class="w-24 h-[3px] bg-sky-500 mx-auto mb-12 rounded-full"></div>

    @php
        $steps = [
            'Pendaftaran Online/Offline',
            'Pengisian Formulir',
            'Penyerahan Berkas',
            'Pembayaran',
            'Wawancara / Assessment',
            'Pengumuman',
        ];
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 px-6">
        @foreach ($steps as $index => $title)
            <div class="relative bg-white border border-gray-200 rounded-2xl shadow-sm px-5 py-8 text-center hover:shadow-md transition-all duration-300">

                {{-- Nomor langkah (biru miring di pojok kiri atas) --}}
                <div class="absolute -top-3 -left-3 transform -rotate-12">
                    <div class="bg-sky-500 text-white font-bold w-10 h-10 flex items-center justify-center rounded-md shadow-md text-lg">
                        {{ $index + 1 }}.
                    </div>
                </div>

                {{-- Isi teks --}}
                <h3 class="font-semibold text-gray-800 text-sm md:text-base leading-snug">
                    {{ $title }}
                </h3>
            </div>
        @endforeach
    </div>
</section>



@endsection
