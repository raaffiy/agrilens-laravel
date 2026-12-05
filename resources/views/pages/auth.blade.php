@extends('layouts.app')

@section('title', 'Login & Register - AgriLens')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center p-4 text-white">
    <main class="w-full max-w-md relative">
        <a href="{{ route('home') }}" class="absolute top-0 left-1/2 -translate-x-1/2 -mt-12 bg-black/50 p-2 rounded-full text-gray-300 hover:text-white hover:bg-green-600 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </a>

        <div id="auth-error" class="hidden bg-rose-500/20 border border-rose-500 text-rose-300 p-3 rounded-xl mb-4 text-sm text-center"></div>
        <div id="auth-success" class="hidden bg-emerald-500/20 border border-emerald-500 text-emerald-300 p-3 rounded-xl mb-4 text-sm text-center"></div>

        {{-- LOGIN FORM --}}
        <section id="login-section" class="bg-black/70 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">🌿 <span class="text-green-400">Agri</span>Lens</h1>
                <p class="text-gray-300 mt-2">Selamat Datang Kembali</p>
            </div>

            <form id="login-form" class="space-y-6">
                <div>
                    <input id="login-email" type="email" placeholder="Email" required
                           class="w-full p-3 pl-4 rounded-lg bg-white/5 border border-white/20 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white/10 transition-all">
                </div>
                <div>
                    <input id="login-password" type="password" placeholder="Password (min. 8 karakter)" required
                           class="w-full p-3 pl-4 rounded-lg bg-white/5 border border-white/20 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white/10 transition-all">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105 text-lg hover:bg-green-500">
                    Login
                </button>
                <p class="text-center text-sm pt-2 text-gray-300">
                    Belum punya akun?
                    <button id="show-register-btn" type="button" class="text-green-300 hover:text-green-200 font-semibold">Daftar sekarang</button>
                </p>
            </form>
        </section>

        {{-- REGISTER FORM --}}
        <section id="register-section" class="hidden bg-black/70 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">🌿 <span class="text-green-400">Agri</span>Lens</h1>
                <p class="text-gray-300 mt-2">Buat Akun Baru</p>
            </div>

            <form id="register-form" class="space-y-5">
                <div>
                    <input id="reg-name" type="text" placeholder="Nama Lengkap" required
                           class="w-full p-3 pl-4 rounded-lg bg-white/5 border border-white/20 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white/10 transition-all">
                </div>
                <div>
                    <input id="reg-email" type="email" placeholder="Email" required
                           class="w-full p-3 pl-4 rounded-lg bg-white/5 border border-white/20 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white/10 transition-all">
                </div>
                <div>
                    <input id="reg-password" type="password" placeholder="Password (min. 8 karakter)" required
                           class="w-full p-3 pl-4 rounded-lg bg-white/5 border border-white/20 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white/10 transition-all">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105 text-lg hover:bg-green-500">
                    Register
                </button>
                <p class="text-center text-sm pt-2 text-gray-300">
                    Sudah punya akun?
                    <button id="show-login-btn" type="button" class="text-green-300 hover:text-green-200 font-semibold">Login</button>
                </p>
            </form>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.AgriLens?.authStore.getToken()) {
        window.location.href = '/admin/konten';
        return;
    }

    const loginSection = document.getElementById('login-section');
    const registerSection = document.getElementById('register-section');
    const errorBox = document.getElementById('auth-error');
    const successBox = document.getElementById('auth-success');

    const showError = (msg) => {
        successBox.classList.add('hidden');
        errorBox.textContent = msg;
        errorBox.classList.remove('hidden');
    };
    const showSuccess = (msg) => {
        errorBox.classList.add('hidden');
        successBox.textContent = msg;
        successBox.classList.remove('hidden');
    };

    document.getElementById('show-register-btn')?.addEventListener('click', () => {
        loginSection.classList.add('hidden');
        registerSection.classList.remove('hidden');
        errorBox.classList.add('hidden');
    });

    document.getElementById('show-login-btn')?.addEventListener('click', () => {
        registerSection.classList.add('hidden');
        loginSection.classList.remove('hidden');
        errorBox.classList.add('hidden');
    });

    document.getElementById('login-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;

        if (password.length < 8) {
            showError('Password minimal 8 karakter.');
            return;
        }

        try {
            const res = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ email, password }),
            });
            const data = await res.json();

            if (res.ok && data.token) {
                window.AgriLens.authStore.setSession(data.token, data.user);
                window.location.href = '/admin/konten';
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                showError(firstErr || data.message || 'Login gagal. Periksa email dan password Anda.');
            }
        } catch {
            showError('Terjadi kesalahan koneksi ke server.');
        }
    });

    document.getElementById('register-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');
        const name = document.getElementById('reg-name').value.trim();
        const email = document.getElementById('reg-email').value.trim();
        const password = document.getElementById('reg-password').value;

        try {
            const res = await fetch('/api/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ name, email, password }),
            });
            const data = await res.json();

            if (res.ok && data.token) {
                window.AgriLens.authStore.setSession(data.token, data.user);
                showSuccess('Registrasi berhasil! Mengalihkan ke dashboard...');
                setTimeout(() => { window.location.href = '/admin/konten'; }, 700);
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                showError(firstErr || data.message || 'Registrasi gagal. Silakan coba lagi.');
            }
        } catch {
            showError('Terjadi kesalahan koneksi ke server.');
        }
    });
});
</script>
@endpush

