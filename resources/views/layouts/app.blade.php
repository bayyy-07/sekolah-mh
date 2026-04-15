<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Islam Al-Muhajirin</title>

    {{-- === Vite CSS & JS utama === --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth; 
        }
    </style>
</head>

<body class="bg-gray-50">

    {{-- === NAVBAR === --}}
    @include('components.navbar')

    {{-- === ISI HALAMAN === --}}
    <main>
        @yield('content')
    </main>

    {{-- === FOOTER === --}}
    @include('components.footer')

    {{-- === Smooth Scroll === --}}
    <script>
        document.querySelectorAll('a.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 80, // offset navbar
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    </script>

    {{-- === SCRIPT DARI HALAMAN LAIN === --}}
    @stack('scripts')

    {{-- === Tes aktif flip-card (fallback kalau JS dari Vite belum jalan) === --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.flip-card').forEach(card => {
                card.addEventListener('click', () => {
                    card.classList.toggle('flip-active');
                });
            });
        });
    </script>


    <!-- Scrip POP UP BERITA -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>




    <!-- SCRIP BACA BERTIA SELENGKAPNYA -->
   <script>
    document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById('toggleBeritaBtn');
    if (!btn) return; // jika tombol tidak ada, stop

    const grid = document.getElementById('beritaGrid');
    const items = Array.from(grid ? grid.querySelectorAll('.berita-item') : []);
    const total = items.length;
    const initialVisible = 3; // tampil awal: 3
    let expanded = false;

    
    if (total <= initialVisible) {
        btn.style.display = 'none';
        return;
    }

    
    function showByIndex(start, end) {
        for (let i = 0; i < items.length; i++) {
            const el = items[i];
            if (i >= start && i <= end) {
                el.style.display = ''; 
            } else {
                el.style.display = 'none';
            }
        }
    }

    
    showByIndex(0, initialVisible - 1);
    btn.innerHTML = 'BACA BERITA LAINNYA <span id="toggleIcon" class="text-lg">⌄</span>';

    btn.addEventListener('click', function () {
        expanded = !expanded;
        if (expanded) {
            // tampilkan semua
            for (let i = 0; i < items.length; i++) {
                items[i].style.display = '';
            }
            btn.innerHTML = 'SEMBUNYIKAN BERITA <span id="toggleIcon" class="text-lg">⌃</span>';
            
        } else {
            // kembali ke 3 yg pertama
            showByIndex(0, initialVisible - 1);
            btn.innerHTML = 'BACA BERITA LAINNYA <span id="toggleIcon" class="text-lg">⌄</span>';
           
        }
    });
});
</script>






<script>
document.addEventListener("DOMContentLoaded", function () {
    const button = document.getElementById("toggleRekanBtn");
    const items = document.querySelectorAll("#rekanGrid .rekan-item");

    if (!button) return; // antisipasi kalau tombol tidak ada

    let expanded = false;

    button.addEventListener("click", function () {
        expanded = !expanded;

        items.forEach((item, index) => {
            if (index >= 3) {
                item.classList.toggle("hidden", !expanded);
            }
        });

        // Ubah teks tombol
        if (expanded) {
            button.innerHTML = `SEMBUNYIKAN REKAN <span class="text-lg">⌃</span>`;
        } else {
            button.innerHTML = `BACA REKAN LAINNYA <span class="text-lg">⌄</span>`;
        }
    });
});
</script>







</body>
</html>
