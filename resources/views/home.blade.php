@extends('layouts.app')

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
            Sekolah Unggul, Berkarakter, dan Islami
        </p>
        <a href="{{ route('ppdb') }}"
           class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 sm:px-8 py-3 sm:py-4 rounded-full transition shadow-lg">
           Daftar Sekarang
        </a>
    </div>

   
</section>


<!-- flex flex-col items-center text-center justify-center min-h-screen bg-black/50 -->

{{-- ================= SAMBUTAN KEPALA SEKOLAH ================= --}}
<section class="py-16 bg-white px-4 sm:px-8 lg:px-16">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row-reverse items-center gap-10">
        {{-- Teks Sambutan --}}
        <div class="flex-1 text-gray-700">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mb-6 text-center md:text-left">
                SAMBUTAN KEPALA SEKOLAH
            </h2>
            <div class="bg-gray-50 border border-gray-200 p-6 sm:p-8 rounded-xl shadow-sm leading-relaxed">
                <p class="italic mb-3">Assalamu’alaikum Warahmatullahi Wabarakatuh.</p>
                <p class="mb-3">
                    Syukur Alhamdulillah atas limpahan rahmat dan karunia Allah SWT. SMK Islam Al-Muhajirin senantiasa
                    berkomitmen mencetak generasi unggul yang beriman, berilmu, dan berakhlakul karimah.
                </p>
                <p>
                    Semoga website ini menjadi sarana informasi bagi masyarakat untuk mengenal profil, kegiatan,
                    dan prestasi sekolah kami.
                </p>
                <p class="mt-6 font-semibold">Hormat kami,</p>
                <p class="text-sky-600 font-bold">Kepala Sekolah</p>
            </div>
        </div>

        {{-- Foto / Placeholder --}}
        <div class="flex-1 flex justify-center">
            <div class="bg-sky-400 w-48 h-48 sm:w-60 sm:h-60 md:w-72 md:h-72 rounded-full flex items-center justify-center shadow-lg">
                <img src="{{ asset('storage/kepala-sekolah.jpg') }}" 
                     alt="" 
                     class="w-44 h-44 sm:w-56 sm:h-56 md:w-64 md:h-64 rounded-full object-cover border-4 border-white shadow-lg">
            </div>
        </div>
    </div>
</section>

{{-- ================= PROFIL SEKOLAH ================= --}}
<section class="py-16 bg-gray-50 px-4 sm:px-8 lg:px-16">
    <div class="max-w-7xl mx-auto text-center">
        {{-- Subjudul kecil --}}
        <h2 class="text-3xl font-extrabold text-gray-900 mb-1">PROFIL</h2>

        {{-- Judul utama --}}
        <h2 class="text-3xl font-extrabold text-gray-900 mb-1">SMK ISLAM AL-MUHAJIRIN</h2>
        <div class="w-24 h-1 bg-sky-500 mx-auto mb-10"></div>


        <div class="flex flex-col md:flex-row items-center gap-10 text-left">
            <div class="flex-1 flex justify-center">
                <img src="{{ asset('storage/' . $logoset->image) }}" alt="Logo SMK Islam Al-Muhajirin"
                     class="w-67 h-67 sm:w-98 md:w-64">
            </div>

            <div class="flex-1 bg-white p-6 sm:p-8 rounded-2xl shadow-md">
                <h3 class="text-sky-600 text-lg font-bold mb-4">SMK ISLAM AL-MUHAJIRIN</h3>
                <p class="text-gray-600 mb-6">
                    SMK Al-Muhajirin berdiri sejak tahun 2007. Kini telah meluluskan lebih dari 1000 siswa dan berlokasi di
                    Jl. Nusantara Raya No. 313, Depok Jaya, Pancoran Mas, Kota Depok.
                </p>

                            {{-- VISI --}}
            <div class="mb-6">
                <h4 class="font-semibold text-gray-800 mb-2 flex items-center gap-2">
                    <span class="bg-sky-500 text-white px-2 py-1 text-xs rounded-md">VISI Kami</span>
                </h4>
                <div class="bg-gray-50 border border-gray-100 rounded-xl p-4">
                    <p class="text-gray-700 leading-relaxed">
                        Menjadikan pribadi yang teguh dalam iman dan takwa, cakap dalam IPTEK,
                        mandiri dan siap bersaing dalam dunia global di bidang teknik komputer jaringan.
                    </p>
                </div>
            </div>

           {{-- MISI --}}
<div>
    <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
        <span class="bg-sky-500 text-white px-2 py-1 text-xs rounded-md">MISI Kami</span>
    </h4>
    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5">
        <ul class="space-y-3 text-gray-700 leading-relaxed">
            

            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png') }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Meningkatkan kegiatan dalam bidang Agama Islam.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png') }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Meningkatkan prestasi dalam bidang akademik dan non akademik.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png')  }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Mengembangkan IPTEK.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png')  }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Mempersiapkan peserta didik dalam tantangan global.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png')  }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Menciptakan pengembangan lingkungan sekolah menuju komunitas belajar.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png')  }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Meningkatkan kinerja profesional guru.</span>
            </li>
            <li class="flex items-start gap-3">
                <img src="{{ asset('storage/icon/accept.png')  }}" alt="centang" class="w-5 h-5 mt-1 flex-shrink-0">
                <span>Meningkatkan partisipasi masyarakat dan dunia usaha untuk mendukung sekolah.</span>
            </li>
        </ul>
    </div>
</div>

        
            </div>
        </div>
    </div>
    
</section>

{{-- ================= KENAPA HARUS SMK ================= --}}
<section class="py-16 bg-white px-4 sm:px-8 lg:px-16 text-center">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mb-2">
            Kenapa Harus SMK ISLAM AL-MUHAJIRIN?
        </h2>
        <p class="text-gray-500 mb-12">Alasan mengapa kami menjadi pilihan terbaik untuk masa depanmu</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            
            {{-- CARD 1 --}}
            <div class="flip-card w-full h-64 cursor-pointer">
                <div class="flip-card-inner">
                    {{-- DEPAN --}}
                    <div class="flip-card-front flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-gray-50">
                        <img src="{{ asset('storage/icon/badge.png') }}" class="w-16 mb-4" alt="Akreditasi">
                        <h4 class="font-semibold text-gray-800">AKREDITASI A+</h4>
                        <p class="text-sm text-gray-600 mt-2">Klik untuk lihat detail</p>
                    </div>
                    {{-- BELAKANG --}}
                    <div class="flip-card-back flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-sky-500 text-white">
                        <h4 class="font-semibold text-lg mb-2">Akreditasi Unggul</h4>
                        <p class="text-sm leading-relaxed text-center">
                            SMK Islam Al-Muhajirin telah memperoleh akreditasi A+ untuk semua program keahlian.
                        </p>
                    </div>
                </div>
            </div>

            {{-- CARD 2 --}}
            <div class="flip-card w-full h-64 cursor-pointer">
                <div class="flip-card-inner">
                    <div class="flip-card-front flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-gray-50">
                        <img src="{{ asset('storage/icon/teacher.png') }}" class="w-14 mb-4" alt="Guru">
                        <h4 class="font-semibold text-gray-800">GURU PROFESIONAL</h4>
                        <p class="text-sm text-gray-600 mt-2">Klik untuk lihat detail</p>
                    </div>
                    <div class="flip-card-back flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-sky-500 text-white">
                        <h4 class="font-semibold text-lg mb-2">Tenaga Pendidik</h4>
                        <p class="text-sm leading-relaxed text-center">
                            Diajarkan oleh guru-guru berpengalaman, kompeten, dan tersertifikasi nasional.
                        </p>
                    </div>
                </div>
            </div>

            {{-- CARD 3 --}}
            <div class="flip-card w-full h-64 cursor-pointer">
                <div class="flip-card-inner">
                    <div class="flip-card-front flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-gray-50">
                        <img src="{{ asset('storage/icon/building.png') }}" class="w-14 mb-4" alt="Fasilitas">
                        <h4 class="font-semibold text-gray-800">FASILITAS LENGKAP</h4>
                        <p class="text-sm text-gray-600 mt-2">Klik untuk lihat detail</p>
                    </div>
                    <div class="flip-card-back flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-sky-500 text-white">
                        <h4 class="font-semibold text-lg mb-2">Sarana Modern</h4>
                        <p class="text-sm leading-relaxed text-center">
                            Dilengkapi dengan laboratorium, ruang praktik, dan perangkat pembelajaran modern.
                        </p>
                    </div>
                </div>
            </div>

            {{-- CARD 4 --}}
            <div class="flip-card w-full h-64 cursor-pointer">
                <div class="flip-card-inner">
                    <div class="flip-card-front flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-gray-50">
                        <img src="{{ asset('storage/icon/support.png') }}" class="w-14 mb-4" alt="Kerjasama">
                        <h4 class="font-semibold text-gray-800">KERJASAMA INDUSTRI</h4>
                        <p class="text-sm text-gray-600 mt-2">Klik untuk lihat detail</p>
                    </div>
                    <div class="flip-card-back flex flex-col justify-center items-center border rounded-xl p-6 shadow bg-sky-500 text-white">
                        <h4 class="font-semibold text-lg mb-2">Mitra Industri</h4>
                        <p class="text-sm leading-relaxed text-center">
                            Bekerjasama dengan berbagai perusahaan nasional untuk praktik kerja dan penyaluran kerja.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= PROGRAM KEAHLIAN ================= --}}
<section class="py-16 bg-gray-50 px-4 sm:px-8 lg:px-16 text-center">
    <div class="max-w-7xl mx-auto">

        {{-- Subjudul kecil --}}
        <p class="text-sky-500 font-semibold uppercase mb-2">PROGRAM KEAHLIAN</p>

        {{-- Judul utama --}}
        <h2 class="text-3xl font-extrabold text-gray-900 mb-1">KONSENTRASI</h2>
        <div class="w-24 h-1 bg-sky-500 mx-auto mb-10"></div>

        {{-- Grid Card --}}
        <div class="grid md:grid-cols-2 gap-8">

            {{-- TKJ --}}
            <div class="flip-card bg-transparent">
                <div class="flip-card-inner min-h-[260px]">
                    
                    {{-- Depan --}}
                    <div class="flip-card-front bg-white rounded-xl p-10 shadow hover:shadow-lg transition flex flex-col justify-center items-center">
                        <div class="border p-2 w-20 h-20 rounded-md shadow flex justify-center items-center mb-4">
                            <img src="{{ asset('storage/icon/settings.png') }}" class="w-16" alt="TKJ">
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2 text-center">TEKNIK KOMPUTER DAN JARINGAN</h4>
                        <p class="text-sm text-gray-600">Klik di sini untuk melihat detail</p>
                    </div>

                    {{-- Belakang --}}
                    <div class="flip-card-back rounded-xl p-6 shadow bg-sky-500 text-white flex flex-col justify-center items-center">
                        <h4 class="font-semibold text-lg mb-2">Kompetensi yang Dipelajari</h4>
                        <p class="text-sm leading-relaxed text-center">
                            Teknik Komputer dan Jaringan merupakan kompetensi keahlian yang fokus pada penguasaan teknologi jaringan komputer, internet, dan perakitan perangkat keras. Lulusan dipersiapkan untuk bekerja di bidang IT Support, teknisi jaringan, hingga administrator sistem.
                        </p>
                    </div>
                </div>
            </div>

            {{-- OTKP --}}
            <div class="flip-card bg-transparent">
                <div class="flip-card-inner min-h-[260px]">

                    {{-- Depan --}}
                    <div class="flip-card-front bg-white rounded-xl p-10 shadow hover:shadow-lg transition flex flex-col justify-center items-center">
                        <div class="border p-2 w-20 h-20 rounded-md shadow flex justify-center items-center mb-4">
                            <img src="{{ asset('storage/icon/company.png') }}" class="w-16" alt="OTKP">
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2 text-center">OTOMATISASI TATA KELOLA PERKANTORAN</h4>
                        <p class="text-sm text-gray-600">Klik di sini untuk melihat detail</p>
                    </div>

                    {{-- Belakang --}}
                    <div class="flip-card-back rounded-xl p-6 shadow bg-sky-500 text-white flex flex-col justify-center items-center">
                        <h4 class="font-semibold text-lg mb-2">Kompetensi yang Dipelajari</h4>
                        <p class="text-sm leading-relaxed text-center">
                            Otomatisasi dan Tata Kelola Perkantoran mempersiapkan peserta didik untuk mampu mengelola administrasi perkantoran, layanan bisnis, serta penggunaan teknologi digital dalam dunia kerja modern.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= BERITA SEKOLAH ================= --}}
<section class="py-16 bg-white px-4 sm:px-8 lg:px-16 text-center">
    <div class="max-w-7xl mx-auto">
        {{-- Subjudul kecil --}}
        <p class="text-sky-500 font-semibold uppercase mb-2">INFORMASI TERKINI</p>

        {{-- Judul utama --}}
        <h2 class="text-3xl font-extrabold text-gray-900 mb-1">BERITA SEKOLAH</h2>
        <div class="w-24 h-1 bg-sky-500 mx-auto mb-10"></div>

        {{-- Grid Berita --}}
        @if(isset($posts) && $posts->count())
            <div id="beritaGrid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $index => $post)
                {{-- setiap kartu diberi atribut data-index untuk JS --}}
                <div
                    class="berita-item bg-white border rounded-xl shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                    data-index="{{ $index }}"
                    @if($index >= 3) style="display: none;" @endif
                >
                    {{-- Gambar Berita --}}
                    <div class="bg-gray-100 w-full h-56 flex items-center justify-center">
                        <img src="{{ $post->image ? asset('storage/'.$post->image) : asset('storage/default.jpg') }}"
                             alt="{{ $post->title }}"
                             class="w-full h-full object-contain bg-white p-2">
                    </div>

                    {{-- Konten Berita --}}
                    <div class="p-6 flex flex-col flex-1 text-left">
                        <h3 class="text-base font-bold text-gray-800 uppercase mb-2 leading-tight">
                            {{ strtoupper(Str::limit($post->title, 70)) }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 flex-1">
                            {{ Str::limit(strip_tags($post->content), 90) }}
                        </p>

                        {{-- Tombol modal tetap menggunakan Alpine (x-data per kartu) --}}
                        <div x-data="{ openModal:false }">
                            <button @click="openModal = true"
                                class="border border-sky-500 text-sky-500 font-medium text-sm px-4 py-2 rounded-lg hover:bg-sky-500 hover:text-white transition self-start">
                                BACA SELENGKAPNYA
                            </button>

                            <div x-show="openModal"
                                 x-transition
                                 class="fixed inset-0 flex items-center justify-center bg-black/60 z-50 p-4"
                                 style="display:none;">
                                <div class="bg-white rounded-xl max-w-2xl w-full p-6 relative overflow-y-auto max-h-[90vh]">
                                    <button @click="openModal = false"
                                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">×</button>

                                    <h3 class="text-lg font-bold text-gray-800 mb-3 uppercase">{{ $post->title }}</h3>

                                    @if($post->image)
                                        <img src="{{ asset('storage/'.$post->image) }}"
                                             class="w-full h-auto max-h-64 object-contain rounded mb-4">
                                    @endif

                                    <div class="text-gray-700 text-sm leading-relaxed">
                                        {!! $post->content !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Belum ada berita untuk saat ini.</p>
        @endif

        {{-- TOMBOL TOGGLE (tetap muncul ketika ada > 3 post) --}}
        @if(isset($posts) && $posts->count() > 3)
        <div class="mt-12">
            <a id="toggleBeritaBtn"
               href="javascript:void(0)"
               class="inline-flex items-center justify-center gap-2 bg-sky-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-sky-600 transition">
                BACA BERITA LAINNYA <span id="toggleIcon" class="text-lg">⌄</span>
            </a>
        </div>
        @endif
    </div>
</section>




{{-- ================= REKANAN INDUSTRI ================= --}}
<section class="py-16 bg-white px-4 sm:px-8 lg:px-16 text-center">
    <div class="max-w-7xl mx-auto">

        <p class="text-sky-500 font-semibold uppercase mb-2">MITRA KAMI</p>
        <h2 class="text-3xl font-extrabold text-gray-900 mb-1">REKANAN INDUSTRI</h2>
        <div class="w-24 h-1 bg-sky-500 mx-auto mb-10"></div>

        @if(isset($partners) && $partners->count())
            <div id="rekanGrid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($partners as $index => $partner)
                <div class="rekan-item bg-white border rounded-xl shadow-sm hover:shadow-md transition overflow-hidden flex flex-col {{ $index >= 3 ? 'hidden' : '' }}">

                    <div class="bg-gray-100 w-full h-56 flex items-center justify-center">
                        <img src="{{ $partner->image ? asset('storage/'.$partner->image) : asset('storage/default.jpg') }}"
                             alt="{{ $partner->title }}"
                             class="w-full h-full object-contain bg-white p-2">
                    </div>

                    <div class="p-6 flex flex-col flex-1 text-left">
                        <h3 class="text-base font-bold text-gray-800 uppercase mb-2 leading-tight">
                            {{ strtoupper(Str::limit($partner->title, 70)) }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 flex-1">
                            {{ Str::limit(strip_tags($partner->body), 90) }}
                        </p>

                        {{-- MODAL --}}
                        <div x-data="{ openModal:false }">
                            <button @click="openModal = true"
                                class="border border-sky-500 text-sky-500 font-medium text-sm px-4 py-2 rounded-lg hover:bg-sky-500 hover:text-white transition self-start">
                                BACA SELENGKAPNYA
                            </button>

                            <div x-show="openModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/60 z-50 p-4" style="display:none;">
                                <div class="bg-white rounded-xl max-w-2xl w-full p-6 relative overflow-y-auto max-h-[90vh]">
                                    <button @click="openModal = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">×</button>
                                    <h3 class="text-lg font-bold text-gray-800 mb-3 uppercase">{{ $partner->title }}</h3>
                                    @if($partner->image)
                                        <img src="{{ asset('storage/'.$partner->image) }}" class="w-full h-auto max-h-64 object-contain rounded mb-4">
                                    @endif
                                    <div class="text-gray-700 text-sm leading-relaxed">
                                        {!! $partner->body !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- END MODAL --}}
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Belum ada rekan industri untuk saat ini.</p>
        @endif

        @if(!empty($partners) && count($partners) > 3)
        <div class="mt-12">
            <a id="toggleRekanBtn"
               href="javascript:void(0)"
               class="inline-flex items-center justify-center gap-2 bg-sky-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-sky-600 transition">
               BACA REKAN LAINNYA <span class="text-lg">⌄</span>
            </a>
        </div>
        @endif


    </div>
</section>

<!-- Ulasan Alumni -->
<section class="py-12 pb-6 bg-white overflow-hidden font-sans ">
    <div class="max-w-7xl mx-auto px-4">

        {{-- HEADER --}}
        
        <p class="text-center text-sky-500 font-semibold uppercase mb-2">ALUMNI KAMI</p>
        <h2 class="text-center text-3xl font-extrabold text-gray-900 mb-1">APA KATA MEREKA</h2>
        <div class="text-center w-24 h-1 bg-sky-500 mx-auto "></div>

        {{-- SLIDER --}}
        <div x-data="{ active: 0, total: {{ count($reviews) }} }" class="relative -mt-4 md:-mt-6">

            <div class="overflow-hidden">
                <div class="flex transition-transform duration-700 ease-in-out"
                     :style="`transform: translateX(-${active * 100}%)`">

                    @foreach($reviews as $review)
                    <div class="min-w-full flex justify-center px-2">

                        <div class="relative w-full max-w-5xl
                                    h-[clamp(280px,55vw,520px)]
                                    flex items-center">

                           {{-- BUBBLE ULASAN --}}
                            <div
                                class="
                                    relative
                                    w-[92%] sm:w-[85%] mx-auto
                                    bg-[#5BC3EE]
                                    rounded-3xl sm:rounded-full
                                    flex items-center
                                    min-h-[140px] sm:min-h-[200px] md:min-h-[260px]
                                    z-10
                                "
                            >


                                

                               {{-- TEKS ULASAN --}}
                                <div
                                    class="
                                        w-full
                                        pl-6 pr-14
                                        sm:pl-8 sm:pr-24
                                        md:pl-16 md:pr-44
                                        text-center
                                    "
                                >
                                    <p
                                        class="
                                            text-white italic
                                            text-[6px]
                                            sm:text-[8px]
                                            md:text-[14px]
                                            leading-relaxed
                                            whitespace-normal
                                            break-words
                                        "
                                    >
                                        {{ $review->review }}
                                    </p>
                                </div>



                                {{-- BUBBLE NAME --}}
                                
                                <div
                                    class="absolute
                                        -bottom-8 sm:-bottom-7 md:-bottom-10
                                        right-5 sm:right-20 md:right-26
                                        bg-[#1AA3E3]
                                        rounded-xl sm:rounded-2xl md:rounded-3xl
                                        px-3 sm:px-5 md:px-7
                                        py-1.5 sm:py-2.5 md:py-4
                                        pr-14 sm:pr-20 md:pr-28
                                        text-white shadow-lg
                                        z-20
                                        w-[82%] sm:w-[45%] mx-auto">

                                    <h4
                                        class="font-bold leading-tight
                                            text-[10px] sm:text-[13px] md:text-[20px]
                                            whitespace-nowrap">
                                        {{ $review->name }}
                                    </h4>

                                    <p
                                        class="opacity-90 leading-tight
                                            text-[8px] sm:text-[11px] md:text-[13px]">
                                        Alumni Angkatan {{ $review->angkatan }}<br>
                                        {{ $review->position }}
                                    </p>
                                </div>


                                {{-- FOTO --}}
                                <img
                                    src="{{ asset('storage/'.$review->photo) }}"
                                    alt="{{ $review->name }}"
                                    class="absolute
                                           right-[clamp(-20px,-3vw,-30px)]
                                           top-50
                                           z-30
                                           object-contain object-bottom
                                           h-[clamp(130px,40vw,360px)]
                                           drop-shadow-xl
                                           pointer-events-none">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- PANAH SLIDER --}}
            @if(count($reviews) > 1)
            <button
                @click="active = active === 0 ? total - 1 : active - 1"
                class="absolute left-2 top-1/2 -translate-y-1/2 z-40
                       bg-white/80 backdrop-blur rounded-full shadow
                       p-2 md:p-3 text-gray-600 hover:text-sky-500">
                <svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <button
                @click="active = active === total - 1 ? 0 : active + 1"
                class="absolute right-2 top-1/2 -translate-y-1/2 z-40
                       bg-white/80 backdrop-blur rounded-full shadow
                       p-2 md:p-3 text-gray-600 hover:text-sky-500">
                <svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            
            @endif
{{-- DOT SLIDER --}}
@if(count($reviews) > 1)
<div class="flex justify-center mt-6 gap-2">
    @foreach($reviews as $i => $r)
        <button
            @click="active = {{ $i }}"
            class="transition-all duration-300 rounded-full"
            :class="active === {{ $i }}
                ? 'bg-[#42CBF0] w-6 h-2'
                : 'bg-gray-300 w-2 h-2'"
            aria-label="Slide {{ $i + 1 }}"
        ></button>
    @endforeach
</div>
@endif

        </div>
    </div>
</section>



@endsection

