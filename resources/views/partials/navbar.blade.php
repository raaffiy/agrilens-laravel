<header class="bg-black/30 backdrop-blur-xl sticky top-0 z-50 shadow-lg">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-3xl font-bold text-white">
            🌿 <span class="text-green-400">Agri</span>Lens
        </a>

        <div class="hidden md:flex items-center space-x-8">
            <a href="{{ route('modules.index') }}" class="transition duration-300 {{ request()->routeIs('modules.*') ? 'text-green-400 font-bold' : 'text-gray-300 hover:text-green-400' }}">Module Edukasi</a>
            <a href="{{ route('news.index') }}" class="transition duration-300 {{ request()->routeIs('news.*') ? 'text-green-400 font-bold' : 'text-gray-300 hover:text-green-400' }}">News - AgriLens</a>
            <a href="{{ route('quiz') }}" class="transition duration-300 {{ request()->routeIs('quiz') ? 'text-green-400 font-bold' : 'text-gray-300 hover:text-green-400' }}">Quiz & Tantangan</a>
            <a href="{{ route('forum') }}" class="transition duration-300 {{ request()->routeIs('forum') ? 'text-green-400 font-bold' : 'text-gray-300 hover:text-green-400' }}">Forum</a>
        </div>

        <div class="hidden md:block" id="nav-auth-desktop">
            <a href="{{ route('auth') }}" class="bg-green-600 hover:bg-green-500 text-white font-bold py-2.5 px-8 rounded-2xl transition duration-300 transform hover:scale-105 inline-block">
                Login
            </a>
        </div>

        <button id="mobile-menu-btn" type="button" class="md:hidden text-white text-3xl focus:outline-none">
            ☰
        </button>
    </nav>

    <div id="mobile-menu" class="hidden backdrop-blur-xl md:hidden">
        <div class="flex flex-col px-6 py-4 space-y-4">
            <a href="{{ route('modules.index') }}" class="text-gray-300 hover:text-green-400 transition duration-300">Module Edukasi</a>
            <a href="{{ route('news.index') }}" class="text-gray-300 hover:text-green-400 transition duration-300">News - AgriLens</a>
            <a href="{{ route('quiz') }}" class="text-gray-300 hover:text-green-400 transition duration-300">Quiz & Tantangan</a>
            <a href="{{ route('forum') }}" class="text-gray-300 hover:text-green-400 transition duration-300">Forum</a>
            <div id="nav-auth-mobile">
                <a href="{{ route('auth') }}" class="block bg-green-600 hover:bg-green-500 text-white font-bold py-3 px-6 text-center rounded-2xl transition duration-300">
                    Login
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn?.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuBtn.textContent = isHidden ? '☰' : '✕';
        });

        const token = window.AgriLens?.authStore.getToken();
        if (token) {
            const desktop = document.getElementById('nav-auth-desktop');
            const mobile = document.getElementById('nav-auth-mobile');
            if (desktop) {
                desktop.innerHTML = `<a href="{{ route('admin.content') }}" class="bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-black py-2.5 px-8 rounded-2xl transition-all shadow-xl shadow-emerald-500/20 active:scale-95 flex items-center gap-2"><span>📊</span> Dashboard</a>`;
            }
            if (mobile) {
                mobile.innerHTML = `<a href="{{ route('admin.content') }}" class="block bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-black py-3 px-6 text-center rounded-2xl transition-all">📊 Dashboard</a>`;
            }
        }
    });
</script>

