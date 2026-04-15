@extends('layouts.ppdb')

@section('content')

{{-- ================= HERO SECTION ================= --}}
@php
    $background = asset('storage/background/' . ($bgImage ?? 'SMK_AM.png'));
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

{{-- ================= MENU CARD SECTION ================= --}}
<section class="max-w-7xl mx-auto py-12 px-6 sm:px-8 md:px-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    {{-- Card 1 --}}
    <div class="bg-white shadow-md hover:shadow-lg rounded-2xl p-6 text-center border border-gray-100 transition-transform hover:scale-105 duration-300">
         <img src="{{ asset('storage/icon/list.png') }}" class="mx-auto w-14 mb-4" alt="Akreditasi">
        <h3 class="font-semibold text-lg md:text-xl mb-2 text-gray-800">Daftar</h3>
        <p class="text-gray-500 mb-5 text-sm md:text-base">Lengkapi Data Calon Peserta Didik</p>
        <a href="{{ route('hdaftar') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
            PENDAFTARAN
        </a>
    </div>

    {{-- Card 2 --}}
    <div class="bg-white shadow-md hover:shadow-lg rounded-2xl p-6 text-center border border-gray-100 transition-transform hover:scale-105 duration-300">
        <img src="{{ asset('storage/icon/enter.png') }}" class="mx-auto w-14 mb-4" alt="Akreditasi">
        <h3 class="font-semibold text-lg md:text-xl mb-2 text-gray-800">Masuk</h3>
        <p class="text-gray-500 mb-5 text-sm md:text-base">Silahkan login dengan Email dan Password</p>
        <a href="{{ route('hlogin') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
            MASUK
        </a>
    </div>

    {{-- Card 3 --}}
    <div class="bg-white shadow-md hover:shadow-lg rounded-2xl p-6 text-center border border-gray-100 transition-transform hover:scale-105 duration-300">
        <img src="{{ asset('storage/icon/contact-list.png') }}" class="mx-auto w-14 mb-4" alt="Akreditasi">
        <h3 class="font-semibold text-lg md:text-xl mb-2 text-gray-800">Alur Pendaftaran</h3>
        <p class="text-gray-500 mb-5 text-sm md:text-base">Alur Pendaftaran PPDB</p>
        <a href="{{ route('alurpen') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
            TAMPILKAN
        </a>
    </div>

    {{-- Card 4 --}}
    <div class="bg-white shadow-md hover:shadow-lg rounded-2xl p-6 text-center border border-gray-100 transition-transform hover:scale-105 duration-300">
        <img src="{{ asset('storage/icon/customer-service.png') }}" class="mx-auto w-14 mb-4" alt="Akreditasi">
        <h3 class="font-semibold text-lg md:text-xl mb-2 text-gray-800">Kontak</h3>
        <p class="text-gray-500 mb-5 text-sm md:text-base">Untuk Informasi Lebih Lanjut</p>
        <a href="{{ route('kontak') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
    HUBUNGI
        </a>

    </div>
</section>

@endsection
