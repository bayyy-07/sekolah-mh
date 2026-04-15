@extends('layouts.hlogin')

@section('content')
<section class="flex items-center justify-center min-h-screen bg-sky-500 px-4 pt-24 pb-24">

    <div class="bg-white rounded-3xl shadow-lg w-full max-w-sm md:max-w-md p-6 sm:p-8 overflow-y-auto scale-85">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-5">
            <img src="{{ asset('storage/' . $logoset->image) }}" alt="Logo Sekolah" class="w-20 h-auto mb-2">
            <h2 class="text-center text-base font-bold text-gray-800 leading-tight">PPDB</h2>
            <h3 class="text-center text-base font-bold text-gray-800 leading-tight">SMK ISLAM AL-MUHAJIRIN</h3>
            <p class="text-center text-xs text-gray-500 mt-1">Sistem Penerimaan Peserta Didik Baru</p>
        </div>

        {{-- Tombol Daftar & Masuk --}}
        <div class="flex justify-center gap-2 mb-6">
            <button class="w-1/2 text-center bg-sky-500 text-white font-semibold py-1.5 text-sm rounded-lg shadow-sm cursor-default">
                <i class="fa-solid fa-clipboard-list mr-1"></i> DAFTAR
            </button>

            <a href="{{ route('hlogin') }}" 
               class="w-1/2 text-center border border-sky-500 text-sky-600 font-semibold py-1.5 text-sm rounded-lg hover:bg-sky-50 transition">
                MASUK
            </a>
        </div>

        {{-- Tampilkan Error Global --}}
        @if($errors->any())
            <div class="p-3 mb-4 bg-red-100 text-red-700 rounded-lg text-xs">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Form Daftar --}}
        <form action="{{ route('hregister.submit') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan Nama Lengkap"
                        class="w-full pl-9 pr-4 py-1.5 text-sm border 
                            @error('nama') border-red-500 @else border-gray-300 @enderror
                            rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                </div>

                @error('nama')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh: almu@gmail.com"
                        class="w-full pl-9 pr-4 py-1.5 text-sm border
                            @error('email') border-red-500 @else border-gray-300 @enderror
                            rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                </div>

                @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-solid fa-venus-mars"></i>
                    </span>
                    <select name="gender"
                        class="w-full pl-9 pr-4 py-1.5 text-sm border
                            @error('gender') border-red-500 @else border-gray-300 @enderror
                            rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                @error('gender')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        class="w-full pl-9 pr-10 py-1.5 text-sm border
                            @error('password') border-red-500 @else border-gray-300 @enderror
                            rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                    <span class="absolute right-3 top-2.5 text-gray-400 cursor-pointer password-toggle">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>

                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 mt-1">
                    Password minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.
                </p>
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password"
                        name="password_confirmation"
                        placeholder="Ulangi Password"
                        class="w-full pl-9 pr-10 py-1.5 text-sm border
                            @error('password_confirmation') border-red-500 @else border-gray-300 @enderror
                            rounded-lg focus:ring-2 focus:ring-sky-400 focus:outline-none">
                    <span class="absolute right-3 top-2.5 text-gray-400 cursor-pointer password-toggle">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>

                @error('password_confirmation')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Daftar --}}
            <button type="submit"
                class="w-full bg-sky-500 text-white text-sm font-semibold py-1.5 rounded-lg shadow-md hover:bg-sky-600 transition">
                DAFTAR
            </button>

        </form>
    </div>
</section>

@push('scripts')

{{-- FontAwesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Toggle Password
    document.querySelectorAll('span.password-toggle').forEach(toggle => {
        toggle.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            input.type = input.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        });
    });

    
});
</script>

@endpush

@endsection
