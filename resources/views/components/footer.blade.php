<footer class="bg-[#12B1F1] text-white pt-12 pb-4">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">

        {{-- === Kolom 1: Tentang Sekolah === --}}
        <div>
            <div class="flex items-center space-x-4">
                @if(isset($logoset) && $logoset->image)
                    <img src="{{ asset('storage/' . $logoset->image) }}" alt="Logo" class="h-16 w-auto object-contain">
                @else
                    <img src="{{ asset('images/default-logo.png') }}" alt="Logo Default" class="h-16 w-auto object-contain">
                @endif

                <h3 class="font-bold text-xl leading-tight">SMK ISLAM AL-MUHAJIRIN</h3>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-white/90">
                Sekolah menengah kejuruan yang fokus pada pendidikan vokasi berkualitas, 
                mempersiapkan siswa dengan keterampilan praktis dan pengetahuan industri modern 
                untuk masa depan yang cerah.
            </p>
        </div>

        {{-- === Kolom 2: Profil === --}}
        <div>
            <h3 class="font-bold text-lg mb-3">PROFILE</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="/" class="flex items-center hover:text-gray-200">› Beranda</a></li>
                <li><a href="{{ route('alurpen') }}" class="flex items-center hover:text-gray-200">› Alur Pendaftaran</a></li>
                <li><a href="{{ route('kontak')}} " class="flex items-center hover:text-gray-200">› Kontak</a></li>
                <li><a href="/ppdb" class="flex items-center hover:text-gray-200">› PPDB</a></li>
                

            </ul>
            <h4 class="font-semibold text-sm mt-4 mb-2">LAYANAN KAMI</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('bscenter')}} "class="flex items-center hover:text-gray-200">› Business Centre</a></li>
            </ul>
        </div>

        {{-- === Kolom 3: Hubungi Kami === --}}
        <div>
            <h3 class="font-bold text-lg mb-3">HUBUNGI KAMI</h3>
            <ul class="space-y-2 text-sm text-white/90">
                <li class="flex items-start">
                    <span class="mr-2">📍</span> 
                    Jl. Nusantara Raya No.313, Depok Jaya,<br>
                    Kec. Pancoran Mas, Kota Depok, Jawa Barat 16432
                </li>
                <li class="flex items-center"><span class="mr-2">📞</span> (021) 77206274</li>
                <li class="flex items-center"><span class="mr-2">✉️</span> smkalmuhajirindepok@yahoo.com</li>
            </ul>

            <h4 class="font-semibold text-sm mt-4 mb-2">IKUTI KAMI</h4>
            <div class="flex space-x-4 text-xl">
                <a href="#" class="hover:text-gray-200 transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-gray-200 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-gray-200 transition"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    {{-- === BOTTOM BAR === --}}
    <div class="border-t border-white/30 mt-10 pt-4 text-center text-sm text-white/80">
        © {{ date('Y') }} SMK ISLAM AL-MUHAJIRIN. Semua Hak Dilindungi.
    </div>
</footer>
