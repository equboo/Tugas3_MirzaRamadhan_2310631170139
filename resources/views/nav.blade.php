<nav class="fixed top-0 left-0 w-full bg-slate-800/50 backdrop-blur-sm border-b border-slate-700/50 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            {{-- Logo / Judul --}}
            <a href="/" class="text-2xl font-bold text-white hover:text-sky-400 transition-colors duration-300">
                Nate's Gallery
            </a>
            
            {{-- Link Navigasi untuk Desktop (md ke atas) --}}
            <div class="hidden md:flex items-center space-x-8">
                <a href="/home" class="text-gray-300 hover:text-sky-400 transition-colors duration-300">Home</a>
                <a href="/buku" class="text-gray-300 hover:text-sky-400 transition-colors duration-300">Buku</a>
                <a href="/movies" class="text-gray-300 hover:text-sky-400 transition-colors duration-300">Movies</a>
                <a href="/tentang" class="text-gray-300 hover:text-sky-400 transition-colors duration-300">Tentang</a>
            </div>

            <div class="md:hidden flex items-center">
                <button id="hamburger-btn" class="text-gray-300 hover:text-white focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-slate-800/80 backdrop-blur-md">
        <a href="/home" class="block py-3 px-4 text-sm text-gray-200 hover:bg-slate-700/50">Home</a>
        <a href="/buku" class="block py-3 px-4 text-sm text-gray-200 hover:bg-slate-700/50">Buku</a>
        <a href="/movies" class="block py-3 px-4 text-sm text-gray-200 hover:bg-slate-700/50">Movies</a>
        <a href="/tentang" class="block py-3 px-4 text-sm text-gray-200 hover:bg-slate-700/50">Tentang</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            hamburgerBtn.addEventListener('click', () => {
                // Toggle (memunculkan/menyembunyikan) kelas 'hidden' pada menu mobile
                mobileMenu.classList.toggle('hidden');
            });
        });
    </script>
</nav>

