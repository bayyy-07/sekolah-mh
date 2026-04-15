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

<!-- Main  -->
<section class="py-20 bg-gray-50 px-4 sm:px-6 lg:px-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

        <!-- Gambar utama -->
        <div class="rounded-xl overflow-hidden shadow-md">
            <img src="{{ asset('storage/bussines_center/' . $TKJMain) }}"
                 alt="TKJ"
                 class="w-full h-full object-cover">
        </div>

        <!-- Konten -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-sky-500 mb-3">
                Teknik Komputer Jaringan
            </h2>

            <p class="text-gray-600 leading-relaxed mb-10 text-sm md:text-base">
                Program TKJ SMK Al-Muhajirin tidak hanya mengajarkan teknologi jaringan, 
                tetapi juga aktif menghadirkan layanan profesional melalui Bussines Centre. 
                Siswa terlibat langsung dalam instalasi jaringan, perakitan komputer, 
                maintenance perangkat, hingga pemasangan CCTV untuk sekolah, UMKM, dan instansi.
            </p>

            <!-- Grid layanan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                <!-- Item 1 -->
                <div class="text-center">
                   <img src="{{ asset('storage/bussines_center/' . $TKJperbaikan) }}"
                         class="rounded-lg mb-4 w-full h-40 object-cover shadow">
                    <h4 class="text-sky-500 font-semibold text-sm mb-2">
                        Perbaikan Unit Komputer
                    </h4>
                    <a href="{{ route('kontakbsc') }}"
                       class="inline-block border border-sky-500 text-sky-500 text-xs px-4 py-1.5 rounded-full hover:bg-sky-500 hover:text-white transition">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Item 2 -->
                <div class="text-center">
                    <img src="{{ asset('storage/bussines_center/' . $TKJinstalasiJaringan) }}"
                         class="rounded-lg mb-4 w-full h-40 object-cover shadow">
                    <h4 class="text-sky-500 font-semibold text-sm mb-2">
                        Instalasi Jaringan
                    </h4>
                    <a href="{{ route('kontakbsc') }}"
                       class="inline-block border border-sky-500 text-sky-500 text-xs px-4 py-1.5 rounded-full hover:bg-sky-500 hover:text-white transition">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Item 3 -->
                <div class="text-center">
                    <img src="{{ asset('storage/bussines_center/' . $TKJpemasanganCCTV) }}"
                         class="rounded-lg mb-4 w-full h-40 object-cover shadow">
                    <h4 class="text-sky-500 font-semibold text-sm mb-2">
                        Pemasangan CCTV
                    </h4>
                    <a href="{{ route('kontakbsc') }}"
                       class="inline-block border border-sky-500 text-sky-500 text-xs px-4 py-1.5 rounded-full hover:bg-sky-500 hover:text-white transition">
                        Hubungi Kami
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>





@endsection
