<div id="admin-sidebar-overlay" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[150] xl:hidden"></div>

<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-[160] w-80 bg-[#111827] border-r border-white/5 p-8 flex flex-col transition-transform duration-300 -translate-x-full xl:translate-x-0 xl:sticky xl:top-0 xl:h-screen">
    <div class="flex items-center justify-between mb-12 px-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-emerald-500/20">
                🌿
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">
                Agri<span class="text-emerald-500">Lens</span>
            </h1>
        </div>
        <button id="admin-sidebar-close" type="button" class="xl:hidden text-2xl text-white">✕</button>
    </div>

    <nav class="space-y-2 flex-grow">
        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold mb-4 px-2">Main Menu</p>
        <a href="{{ route('admin.content') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.content') ? 'bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5 font-medium' }}">
            <span class="text-xl">🛠️</span>
            Content Management
        </a>
        <a href="{{ route('admin.profile') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.profile') ? 'bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5 font-medium' }}">
            <span class="text-xl">👤</span>
            Admin Profile
        </a>
        <hr class="my-6 border-white/5">
        <a href="{{ route('home') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 transition-all">
            <span class="text-xl">🏠</span>
            Back to Website
        </a>
    </nav>

    <div class="mt-auto pt-8 border-t border-white/5">
        <button id="admin-logout-btn" type="button" class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl text-rose-400 hover:bg-rose-500/10 font-bold transition-all w-full text-left border border-transparent hover:border-rose-500/20">
            <div class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                🚪
            </div>
            Logout
        </button>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('admin-sidebar-overlay');
        const closeBtn = document.getElementById('admin-sidebar-close');
        const logoutBtn = document.getElementById('admin-logout-btn');

        window.openAdminSidebar = () => {
            sidebar?.classList.remove('-translate-x-full');
            overlay?.classList.remove('hidden');
        };
        const closeSidebar = () => {
            sidebar?.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
        };

        overlay?.addEventListener('click', closeSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        logoutBtn?.addEventListener('click', () => window.AgriLens?.logoutUser());
    });
</script>

