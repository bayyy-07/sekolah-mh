<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center py-3 px-6">
        <a href="/" class="flex items-center gap-3">
            @if($logoset && $logoset->image)
                <img src="{{ asset('storage/' . $logoset->image) }}" alt="Logo" class="h-12 w-12 object-contain">
            @else
                <img src="{{ asset('images/default-logo.png') }}" alt="Logo Default" class="h-12 w-12 object-contain">
            @endif
            <span class="font-semibold text-lg text-gray-700">SMK Islam Al-Muhajirin</span>
        </a>

        <ul class="hidden md:flex space-x-6 text-gray-700 font-medium">
            <li><a href="/" class="hover:text-blue-600">Beranda</a></li>
            <li><a href="{{ route('alurpen') }}" class="hover:text-blue-600">Alur Pendaftaran</a>
            <li><a href="{{ route('bscenter') }} " class="hover:text-blue-600">Business center</a></li>

            <li><a href="{{ route('kontak') }}" class="hover:text-blue-600">Kontak</a></li>
            <a href="/ppdb" 
   class="bg-[#1DB1F1] text-white px-3 py-1 rounded transition duration-200 hover:bg-[#0d8dc3] cursor-pointer">
   PPDB
</a>

        </ul>

        <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
            ☰
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden flex flex-col space-y-3 px-6 pb-3 md:hidden bg-white">
        <a href="/" class="hover:text-blue-600">Beranda</a>
        <a href="{{ route('alurpen') }}" class="hover:text-blue-600">Alur Pendaftaran</a>
        <a href="{{ route('bscenter')}} " class="hover:text-blue-600">Business center</a>
        <a href="{{ route('kontak') }}">Kontak</a>

        <a href="/ppdb"  class="bg-[#1DB1F1] text-white px-3 py-1 rounded transition duration-200 hover:bg-[#1099d4]">PPDB</a>
    </div>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</nav>
