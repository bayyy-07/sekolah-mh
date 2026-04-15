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

        {{-- Menu Desktop --}}
        <div class="hidden md:flex items-center gap-6 text-gray-700 font-medium">
            <a href="/" class="hover:text-blue-600">Beranda</a>
            <a href="{{ route('alurpen') }}" class="hover:text-blue-600">Alur Pendaftaran</a>
            <a href="{{ route('kontak') }}" class="hover:text-blue-600">Kontak</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-600 text-white px-4 py-1 rounded-lg text-sm hover:bg-red-700 transition">
                    Logout
                </button>
            </form>
        </div>

        {{-- Mobile Button --}}
        <button id="menu-btn" class="md:hidden text-gray-700 text-2xl focus:outline-none">
            ☰
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden flex flex-col space-y-3 px-6 pb-3 md:hidden bg-white">
        <a href="/" class="hover:text-blue-600">Beranda</a>
        <a href="{{ route('alurpen') }}" class="hover:text-blue-600">Alur Pendaftaran</a>
        <a href="{{ route('kontak') }}" class="hover:text-blue-600">Kontak</a>

        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit"
                class="bg-red-600 text-white w-full px-4 py-2 rounded-lg text-sm hover:bg-red-700 transition">
                Logout
            </button>
        </form>
    </div>
</nav>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
