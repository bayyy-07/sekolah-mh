@extends('layouts.ppdb')

@section('content')


<!-- {{-- ================= HERO SECTION ================= --}}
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

   
</section> -->



{{-- ================== KONTEN UTAMA ================== --}}
<section class="py-16 bg-gray-50 px-4 sm:px-6 lg:px-10">
    <div class="max-w-6xl mx-auto">
        {{-- Judul --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Hubungi Kami</h2>
            <p class="text-gray-600 text-sm md:text-base leading-relaxed">
                Apabila kamu memiliki pertanyaan lebih lanjut tentang <br class="hidden sm:block">
                <span class="">Business Center SMK Islam Al-Muhajirin</span>, kamu dapat menghubungi kontak di bawah ini
            </p>
            <div class="w-24 h-[3px] bg-sky-500 mx-auto mt-4 rounded-full"></div>
        </div>

        {{-- Grid 2 kolom --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Kolom kiri --}}
            <div class="w-full max-w-md mx-auto bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8 text-center">

                {{-- Bagian Waktu Pendaftaran --}}
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-sky-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Waktu Buka
                </h3>

                <div class="bg-sky-50 border border-sky-100 text-gray-700 font-semibold rounded-xl py-3 px-4 mb-6 text-sm md:text-base">
                    Senin - Jumat = 08.00 s/d 16.00
                </div>

                {{-- Informasi Pendaftaran --}}
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">Informasi Kontak </h3>

                <div class="space-y-4">
                    {{-- Kontak 1 --}}
                    <div
                        class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-center sm:text-left">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="bg-sky-100 text-sky-600 p-2 rounded-full flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A13.937 13.937 0 0112 15c3.314 0 6.314 1.21 8.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-800 text-sm md:text-base break-words">
                                Ibu Isna
                            </p>
                        </div>

                        <a href="https://wa.me/6281911223033" target="_blank"
                            class="flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-600 text-white text-sm px-3 py-2 rounded-lg transition w-full sm:w-auto flex-shrink-0 text-center">
                            <img src="{{ asset('storage/icon/whatsapp.png') }}" alt="WA" class="w-4 h-4">
                            Hubungi via WhatsApp
                        </a>
                    </div>

                    {{-- Kontak 2 --}}
                    <div
                        class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-center sm:text-left">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="bg-sky-100 text-sky-600 p-2 rounded-full flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A13.937 13.937 0 0112 15c3.314 0 6.314 1.21 8.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-800 text-sm md:text-base break-words">
                                Bapak Wawan
                            </p>
                        </div>

                        <a href="https://wa.me/6281219849034" target="_blank"
                            class="flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-600 text-white text-sm px-3 py-2 rounded-lg transition w-full sm:w-auto flex-shrink-0 text-center">
                            <img src="{{ asset('storage/icon/whatsapp.png') }}" alt="WA" class="w-4 h-4">
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>



            {{-- Kolom kanan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <div class="w-full h-64 md:h-72 rounded-xl overflow-hidden mb-5">
                    <iframe 
                        class="w-full h-full border-0"
                        src="https://www.google.com/maps?q=SMK+Islam+Al-Muhajirin+Depok&output=embed"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>

                <h3 class="text-lg font-bold text-gray-800 mb-3 text-center">Lokasi Pendaftaran</h3>
                <div class="flex items-start gap-3 bg-sky-50 border border-sky-100 rounded-xl p-4">
                    <div class=" text-white p-2">
                        <img src="{{ asset('storage/icon/gedung.png') }}" class="mx-auto w-8 mb-3" alt="Akreditasi">
                            <!-- <path stroke-linecap="round" stroke-linejoin="round" stroke-width="5" 
                                d="M17.657 16.657L13.414 12.414A4 4 0 1112.414 11.414l4.243 4.243a1 1 0 01-1.414 1.414z" /> -->
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Gedung SMK AL-Muhajirin</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Jl. Nusantara Raya No.313, Depok Jaya,<br>
                            Kec. Pancoran Mas, Kota Depok, Jawa Barat
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



@endsection
