@extends('layouts.hlogin')

@section('content')
<section class="flex items-center justify-center h-screen bg-sky-500 px-4 overflow-hidden">
    <div class="bg-white rounded-3xl shadow-lg w-full max-w-sm md:max-w-md p-6 sm:p-8 relative z-10 max-h-[90vh] overflow-y-auto scale-85">
        {{-- Logo --}}
        <div class="flex flex-col items-center mb-5">
            <img src="{{ asset('storage/' . $logoset->image) }}" alt="Logo Sekolah" class="w-20 h-auto mb-2">
            <h2 class="text-center text-base font-bold text-gray-800 leading-tight">PPDB</h2>
            <h3 class="text-center text-base font-bold text-gray-800 leading-tight">SMK ISLAM AL-MUHAJIRIN</h3>
            <p class="text-center text-xs text-gray-500 mt-1">Sistem Penerimaan Peserta Didik Baru</p>
        </div>

        {{-- Tombol Daftar & Masuk --}}
        <div class="flex justify-center gap-2 mb-6">
            <a href="{{ route('hdaftar') }}" 
               class="w-1/2 text-center border border-sky-500 text-sky-600 font-semibold py-1.5 text-sm rounded-lg hover:bg-sky-50 transition">
                DAFTAR
            </a>
            <button class="w-1/2 text-center bg-sky-500 text-white font-semibold py-1.5 text-sm rounded-lg shadow-sm cursor-default">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> MASUK
            </button>
        </div>

        {{-- Form Login --}}
        <form action="{{ route('hlogin.submit') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email" name="email" placeholder="Masukkan Email"
                        class="w-full pl-9 pr-4 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                </div>
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" placeholder="Masukkan Password"
                        class="w-full pl-9 pr-10 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                    <span class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">
                        <i class="fa-regular fa-eye"></i>
                    </span>
                </div>
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tombol Masuk --}}
            <button type="submit"
                class="w-full bg-sky-500 text-white text-sm font-semibold py-1.5 rounded-lg shadow-md hover:bg-sky-600 transition">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> Masuk
            </button>
        </form>
    </div>
</section>

@push('scripts')
<script src="https://kit.fontawesome.com/6dcf1d6a2c.js" crossorigin="anonymous"></script>
@endpush
@endsection
