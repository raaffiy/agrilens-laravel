@extends('layouts.admin')

@section('title', 'Admin Profile - AgriLens')

@section('content')
<main class="flex-1 p-6 lg:p-12 max-w-6xl mx-auto w-full">
    {{-- Toast --}}
    <div id="profile-toast" class="hidden fixed top-8 right-8 z-[100] px-6 py-4 rounded-2xl border flex items-center gap-3 shadow-2xl"></div>

    <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex items-center gap-4">
            <button id="open-sidebar-btn" type="button" class="xl:hidden w-12 h-12 bg-[#111827] border border-white/10 rounded-xl flex items-center justify-center text-xl">
                ☰
            </button>
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-1 md:mb-2 tracking-tight">Admin Profile</h2>
                <div class="flex items-center gap-2 text-slate-400 text-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Manage your credentials
                </div>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- Avatar Card --}}
        <section class="lg:col-span-4 flex flex-col items-center">
            <div class="w-full bg-[#111827] rounded-[2.5rem] border border-white/5 p-10 flex flex-col items-center shadow-2xl">
                <div class="relative group mb-6">
                    <div id="avatar-initial" class="w-40 h-40 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-[2rem] flex items-center justify-center text-6xl font-black text-white shadow-2xl shadow-emerald-500/30">
                        A
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-slate-900 border-4 border-[#111827] rounded-2xl flex items-center justify-center text-xl shadow-lg">
                        🏅
                    </div>
                </div>
                <h3 id="avatar-name" class="text-2xl font-black text-white mb-1 tracking-tight">Loading...</h3>
                <p class="text-slate-500 font-bold text-sm mb-8 tracking-widest uppercase">Super Admin Access</p>
            </div>
        </section>

        {{-- Settings Form --}}
        <section class="lg:col-span-8 space-y-8">
            <div class="bg-[#111827] rounded-[2.5rem] border border-white/5 p-10 shadow-2xl">
                <h4 class="text-xl font-bold text-white mb-8 flex items-center gap-3">
                    <span class="w-1.5 h-6 rounded-full bg-emerald-500"></span>
                    Account Information
                </h4>
                <form id="profile-form" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Full Name</label>
                            <input id="profile-name" type="text" required placeholder="Enter your full name"
                                   class="w-full bg-white/[0.03] border border-white/10 p-4 rounded-2xl focus:ring-2 ring-emerald-500/50 outline-none text-white font-bold transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Email Address (Fixed)</label>
                            <div class="relative">
                                <input id="profile-email" type="text" disabled
                                       class="w-full bg-white/[0.01] border border-white/5 p-4 rounded-2xl text-slate-500 font-bold cursor-not-allowed pr-12">
                                <span class="absolute right-4 top-4 text-xl grayscale">🔒</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-white/5 flex flex-col sm:flex-row gap-4">
                        <button type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-400 text-slate-900 py-4 rounded-2xl font-black transition-all shadow-xl shadow-emerald-500/20 active:scale-95">
                            Synchronize Changes
                        </button>
                        <button id="open-password-modal-btn" type="button" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-black border border-white/10 transition-all">
                            Security Update
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>

{{-- Password Modal --}}
<div id="password-modal" class="hidden fixed inset-0 bg-[#0a0f1c]/95 backdrop-blur-2xl flex items-center justify-center p-6 z-[200]">
    <div class="bg-[#111827] w-full max-w-md rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-500/10 to-teal-500/10 p-8 border-b border-white/5 relative">
            <h3 class="text-2xl font-black text-white tracking-tight flex items-center gap-3">
                <span class="p-2 bg-emerald-500/20 rounded-lg text-xl">🛡️</span>
                Security Update
            </h3>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1 ml-12">Update your authentication</p>
            <button id="close-password-modal-btn" type="button" class="absolute top-8 right-8 w-8 h-8 rounded-full bg-white/5 flex items-center justify-center hover:bg-rose-500/20 hover:text-rose-400 transition-all text-sm">✕</button>
        </div>

        <form id="password-form" class="p-8 space-y-5">
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Current Password</label>
                <input id="old-password" type="password" required placeholder="Enter current password"
                       class="w-full bg-white/[0.02] border border-white/10 p-4 rounded-2xl outline-none focus:ring-2 ring-emerald-500/40 text-white font-bold text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">New Password (8+ chars)</label>
                <input id="new-password" type="password" required placeholder="Enter new password"
                       class="w-full bg-white/[0.02] border border-white/10 p-4 rounded-2xl outline-none focus:ring-2 ring-emerald-500/40 text-white font-bold text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Confirm New Password</label>
                <input id="confirm-password" type="password" required placeholder="Repeat new password"
                       class="w-full bg-white/[0.02] border border-white/10 p-4 rounded-2xl outline-none focus:ring-2 ring-emerald-500/40 text-white font-bold text-sm">
            </div>

            <div id="password-modal-error" class="hidden bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl text-xs font-bold"></div>

            <div class="pt-4 flex gap-3">
                <button id="cancel-password-modal-btn" type="button" class="flex-1 px-6 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-black transition-all text-sm border border-white/5">Cancel</button>
                <button id="save-password-btn" type="submit" class="flex-[2] bg-emerald-500 hover:bg-emerald-400 text-slate-900 py-4 rounded-2xl font-black transition-all shadow-xl shadow-emerald-500/20 text-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const toast = document.getElementById('profile-toast');
    const nameInput = document.getElementById('profile-name');
    const emailInput = document.getElementById('profile-email');
    const avatarName = document.getElementById('avatar-name');
    const avatarInitial = document.getElementById('avatar-initial');
    const passwordModal = document.getElementById('password-modal');
    const passwordError = document.getElementById('password-modal-error');

    document.getElementById('open-sidebar-btn')?.addEventListener('click', () => window.openAdminSidebar?.());

    function showToast(text, type) {
        toast.className = `fixed top-8 right-8 z-[100] px-6 py-4 rounded-2xl border flex items-center gap-3 shadow-2xl ${
            type === 'success'
                ? 'bg-emerald-500/10 border-emerald-500/50 text-emerald-400'
                : 'bg-rose-500/10 border-rose-500/50 text-rose-400'
        }`;
        toast.innerHTML = `<span class="text-xl">${type === 'success' ? '✅' : '❌'}</span><span class="font-bold">${text}</span>`;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 4000);
    }

    function applyUser(user) {
        if (!user) return;
        const displayName = user.name || user.nama || 'Admin';
        nameInput.value = displayName;
        emailInput.value = user.email || '';
        avatarName.textContent = displayName;
        avatarInitial.textContent = displayName.charAt(0).toUpperCase();
    }

    applyUser(window.AgriLens?.authStore.getUser());

    try {
        const res = await window.AgriLens.apiFetch('/api/me');
        const data = await res.json();
        if (res.ok && data.user) {
            window.AgriLens.authStore.updateUser(data.user);
            applyUser(data.user);
        }
    } catch {}

    document.getElementById('profile-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await window.AgriLens.apiFetch('/api/update-profile', {
                method: 'POST',
                body: JSON.stringify({ name: nameInput.value.trim() }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                window.AgriLens.authStore.updateUser(data.user);
                applyUser(data.user);
                showToast('Profil berhasil diperbarui!', 'success');
            } else {
                showToast(data.message || 'Gagal memperbarui profil.', 'error');
            }
        } catch {
            showToast('Terjadi kesalahan server.', 'error');
        }
    });

    const closePwdModal = () => {
        passwordModal.classList.add('hidden');
        passwordError.classList.add('hidden');
        document.getElementById('password-form').reset();
    };
    document.getElementById('open-password-modal-btn')?.addEventListener('click', () => passwordModal.classList.remove('hidden'));
    document.getElementById('close-password-modal-btn')?.addEventListener('click', closePwdModal);
    document.getElementById('cancel-password-modal-btn')?.addEventListener('click', closePwdModal);

    document.getElementById('password-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        passwordError.classList.add('hidden');
        const oldPassword = document.getElementById('old-password').value;
        const newPassword = document.getElementById('new-password').value;
        const confirmPassword = document.getElementById('confirm-password').value;

        if (newPassword.length < 8) {
            passwordError.textContent = '⚠️ Password baru minimal 8 karakter.';
            passwordError.classList.remove('hidden');
            return;
        }
        if (newPassword !== confirmPassword) {
            passwordError.textContent = '⚠️ Konfirmasi password tidak cocok.';
            passwordError.classList.remove('hidden');
            return;
        }

        try {
            const res = await window.AgriLens.apiFetch('/api/update-password', {
                method: 'POST',
                body: JSON.stringify({ old_password: oldPassword, new_password: newPassword }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                closePwdModal();
                showToast('Password berhasil diperbarui!', 'success');
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                passwordError.textContent = `⚠️ ${firstErr || data.message || 'Gagal memperbarui password.'}`;
                passwordError.classList.remove('hidden');
            }
        } catch {
            passwordError.textContent = '⚠️ Terjadi kesalahan koneksi ke server.';
            passwordError.classList.remove('hidden');
        }
    });
});
</script>
@endpush

