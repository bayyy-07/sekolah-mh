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
            Business Center SMK Islam Al-Muhajirin
        </h1>
        
        
    </div>

</section> -->

<!-- Main  -->
<section class="py-20 bg-white px-4 sm:px-6 lg:px-12">
    <div class="max-w-7xl mx-auto">

        <!-- Heading -->
        <div class="text-center mb-14">
            <p class="text-sky-500 text-sm font-semibold mb-2">
                Konsentrasi Keahlian
            </p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-wide">
                Bussines Centre
            </h2>
            <div class="w-24 h-[3px] bg-sky-500 mx-auto mt-5 rounded-full"></div>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">

            <!-- Card 1 -->
            <div
                class="bg-sky-500 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-8 md:p-10 text-center text-white">

                <div
                    class="w-20 h-20 mx-auto mb-6 rounded-xl border border-white/30 flex items-center justify-center">
                    <!-- Icon Komputer -->
                    <img src="{{ asset('storage/bussines_center/logoTKJ.png') }}" class="w-10 h-10" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9.75 17L9 21h6l-.75-4M3 13.5V5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25V13.5A2.25 2.25 0 0118.75 15.75H5.25A2.25 2.25 0 013 13.5z" />
                    </svg>
                </div>

                <h3 class="text-lg md:text-xl font-bold uppercase mb-4 tracking-wide">
                    Teknik Komputer dan Jaringan
                </h3>

                <a href="{{ route('tkj') }}"
                    class="inline-flex items-center justify-center border border-white/70 text-white text-sm px-6 py-2 rounded-full hover:bg-white hover:text-sky-500 transition">
                    Klik disini untuk melihat detail
                </a>
            </div>

            <!-- Card 2 -->
            <div
                class="bg-sky-500 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-8 md:p-10 text-center text-white">

                <div
                    class="w-20 h-20 mx-auto mb-6 rounded-xl border border-white/30 flex items-center justify-center">
                    <!-- Icon Desain -->
                   <img src="{{ asset('storage/bussines_center/LogoDKV.png') }}" class="w-10 h-10" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15.232 5.232l3.536 3.536M9 11l6 6M3 21l3.75-.75L17.25 9.75a1.5 1.5 0 000-2.121l-2.879-2.879a1.5 1.5 0 00-2.121 0L3.75 16.125 3 21z" />
                    </svg>
                </div>

                <h3 class="text-lg md:text-xl font-bold uppercase mb-4 tracking-wide">
                    Design Komunikasi Visual
                </h3>

                <a href="{{ route('dkv') }}"
                    class="inline-flex items-center justify-center border border-white/70 text-white text-sm px-6 py-2 rounded-full hover:bg-white hover:text-sky-500 transition">
                    Klik disini untuk melihat detail
                </a>
            </div>

        </div>
    </div>
</section>




@endsection
