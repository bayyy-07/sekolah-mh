@extends('layouts.ppdb-lg')

@section('title', 'Dashboard PPDB - SMK Al-Muhajirin')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-start bg-gray-50">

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


{{-- ===== USER INFO & MENU SECTION ===== --}}
<div class="min-h-screen w-full flex flex-col items-center bg-gray-50 py-8 px-4">

    {{-- ================= HEADER & STEP PROGRESS ================= --}}
    <div class="w-full max-w-3xl">

        <h2 class="text-xl font-semibold text-sky-600 mb-6 flex items-center gap-2">
            <img src="{{ asset('storage/icon/list.png') }}" class="w-6" />
            Pendaftaran Online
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
                        {{ $index == 0 ? 'bg-sky-500 text-white' : 'bg-gray-400 text-white' }}
                    ">
                        {{ $index + 1 }}
                    </div>
                    {{-- LABEL --}}
                    <p class="text-xs mt-2 text-gray-700">{{ $label }}</p>
                </div>
            @endforeach

        </div>

    </div>

    {{-- ================= FORM PENDAFTARAN ================= --}}
    <form method="POST" action="{{ route('ppdb.dashboard.submit') }}" class="w-full max-w-3xl bg-white p-6 rounded-2xl shadow">
        @csrf

        <h3 class="text-lg font-semibold text-gray-700 mb-4">Biodata Siswa</h3>
        <hr class="mb-6">

        {{-- nama + gender --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Jenis Kelamin</label>
                <div class="flex gap-4 mt-2">
                    <label class="flex gap-2">
                        <input type="radio" name="gender" value="L"  {{ old('gender', $biodata->gender ?? '')=='L' ? 'checked' : '' }}>
                        Laki-laki
                    </label>
                    <label class="flex gap-2">
                        <input type="radio" name="gender" value="P" {{ old('gender', $biodata->gender ?? '')=='P' ? 'checked' : '' }}>
                        Perempuan
                    </label>
                </div>
            </div>
        </div>


        {{-- tempat tanggal lahir --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $biodata->tempat_lahir ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- nisn tahun lulus --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">NISN</label>
                <input type="text" name="nisn" required value="{{ old('nisn', $biodata->nisn ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Tahun Lulus</label>
                <input type="number" name="tahun_lulus" min="2000" max="2099" required value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- alamat --}}
        <div class="mb-4">
            <label class="text-sm font-semibold">Alamat Siswa</label>
            <input type="text" name="alamat" required value="{{ old('alamat', $biodata->alamat ?? '') }}"
                   class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
        </div>


        {{-- prov kota --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">Provinsi</label>
                <input type="text" name="provinsi" required value="{{ old('provinsi', $biodata->provinsi ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Kota/Kabupaten</label>
                <input type="text" name="kota" required value="{{ old('kota', $biodata->kota ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- kec kel --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">Kecamatan</label>
                <input type="text" name="kecamatan" required value="{{ old('kecamatan', $biodata->kecamatan ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Kelurahan</label>
                <input type="text" name="kelurahan" required value="{{ old('kelurahan', $biodata->kelurahan ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- RT RW --}}
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="text-sm font-semibold">RT</label>
                <input type="text" name="rt" required value="{{ old('rt', $biodata->rt ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-semibold">RW</label>
                <input type="text" name="rw" required value="{{ old('rw', $biodata->rw ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- tambahan --}}
        <h3 class="text-lg font-semibold mb-4 text-gray-700">Data Tambahan</h3>
        <hr class="mb-6">


        {{-- phone - nik --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm font-semibold">No WA aktif</label>
                <input type="text" name="telepon" required value="{{ old('telepon', $biodata->telepon ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">NIK</label>
                <input type="text" name="nik" required value="{{ old('nik', $biodata->nik ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        {{-- ibu - kk --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="text-sm font-semibold">Nama Ibu Kandung</label>
                <input type="text" name="nama_ibu" required value="{{ old('nama_ibu', $biodata->nama_ibu ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Nomor KK</label>
                <input type="text" name="no_kk" required value="{{ old('no_kk', $biodata->no_kk ?? '') }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>


        <div class="flex justify-between mt-10">
            <a href="{{ route('ppdb.dashboard') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</a>

            <button type="submit"
                    class="px-6 py-2 bg-sky-500 hover:bg-sky-600 text-white rounded-lg shadow">
                Lanjutkan
            </button>
        </div>

    </form>

</div>

{{-- ===== RESPONSIVE STYLE FIX ===== --}}
<style>
    @media (max-width: 768px) {
        .grid-cols-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .h-\[250px\] {
            height: auto !important;
        }
    }

    @media (max-width: 480px) {
        .grid-cols-4 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }
    }

    /* Saat layar sangat tinggi seperti Galaxy Fold, pakai contain agar gambar tidak terpotong */
  /* @media (max-aspect-ratio: 3/4) {
      section img {
          object-fit: contain !important;
          background-color: #000;
      }
  } */
    
</style>



</div>
@endsection
