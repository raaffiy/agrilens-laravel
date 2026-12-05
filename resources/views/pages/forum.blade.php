@extends('layouts.app')

@section('title', 'Forum Diskusi - AgriLens')

@section('content')
<div class="min-h-screen">
    {{-- HERO --}}
    <section class="container mx-auto px-6 py-16 text-center">
        <div class="bg-black/40 backdrop-blur-xl p-10 rounded-3xl shadow-2xl">
            <h1 class="text-4xl md:text-6xl font-bold text-white">Forum Diskusi & Tanya Jawab</h1>
            <p class="mt-4 text-lg text-gray-300 max-w-3xl mx-auto">
                Saling berbagi pengalaman, bertanya, dan belajar bersama komunitas petani dan warga.
            </p>
            <button id="open-forum-modal" type="button"
                    class="inline-block mt-8 bg-green-600 hover:bg-green-500 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105">
                + Buat Pertanyaan
            </button>
        </div>
    </section>

    {{-- SEARCH --}}
    <div class="container mx-auto px-6 -mt-6">
        <div class="bg-black/40 backdrop-blur-xl p-6 rounded-2xl shadow-xl">
            <input id="forum-search" type="text" placeholder="🔍 Cari pertanyaan atau topik..."
                   class="w-full bg-black/30 border border-gray-600 rounded-xl px-4 py-3 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
    </div>

    {{-- LIST DISKUSI --}}
    <section id="discussions-list" class="container mx-auto px-6 py-16 space-y-6">
        <p class="text-center text-gray-400">Memuat diskusi...</p>
    </section>

    {{-- MODAL FORM --}}
    <div id="forum-modal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex justify-center items-center z-[999] p-4">
        <div class="bg-gray-900 p-8 rounded-2xl w-full max-w-lg shadow-[0_0_40px_rgba(0,255,150,0.2)] border border-green-500/20 relative">
            <button id="close-forum-modal" type="button" class="absolute top-4 right-4 text-gray-400 hover:text-white text-2xl">✖</button>
            <h2 class="text-3xl font-bold text-green-400 mb-2">Buat Pertanyaan</h2>
            <p class="text-gray-400 mb-6 text-sm">Tanyakan permasalahanmu dan bantu dapatkan jawaban dari komunitas AgriLens.</p>

            <div id="forum-form-error" class="hidden bg-rose-500/20 border border-rose-500 text-rose-300 p-3 rounded-xl mb-4 text-sm"></div>

            <form id="forum-form" class="space-y-5">
                <div>
                    <label class="text-gray-300 text-sm block mb-1">Topik Modul Terkait (Opsional)</label>
                    <select id="forum-module-id" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-gray-200 focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="">-- Umum / Semua Topik --</option>
                    </select>
                </div>
                <div>
                    <label class="text-gray-300 text-sm block mb-1">Isi Pertanyaan</label>
                    <textarea id="forum-content" rows="4" placeholder="Tulis detail pertanyaan kamu..." required
                              class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-gray-200 focus:ring-2 focus:ring-green-500 outline-none transition"></textarea>
                </div>
                <button id="forum-submit-btn" type="submit"
                        class="w-full bg-green-600 hover:bg-green-500 disabled:opacity-50 text-white font-semibold py-3 rounded-xl shadow-lg shadow-green-600/20 active:scale-[0.97] transition duration-200">
                    Kirim Pertanyaan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const listEl = document.getElementById('discussions-list');
    const searchEl = document.getElementById('forum-search');
    const modal = document.getElementById('forum-modal');
    const form = document.getElementById('forum-form');
    const moduleSelect = document.getElementById('forum-module-id');
    const contentInput = document.getElementById('forum-content');
    const errorBox = document.getElementById('forum-form-error');
    const submitBtn = document.getElementById('forum-submit-btn');

    let openAnswers = {};

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
    }

    async function loadModules() {
        try {
            const res = await fetch('/api/modules', { headers: { Accept: 'application/json' } });
            const json = await res.json();
            const modules = json.data || [];
            modules.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = `${m.title} (${m.category})`;
                moduleSelect.appendChild(opt);
            });
        } catch {}
    }

    async function fetchDiscussions(search = '') {
        listEl.innerHTML = '<p class="text-center text-gray-400">Memuat diskusi...</p>';
        try {
            const url = search ? `/api/discussions?search=${encodeURIComponent(search)}` : '/api/discussions';
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            const items = json.data || [];

            if (items.length === 0) {
                listEl.innerHTML = '<p class="text-center text-gray-400">Belum ada diskusi.</p>';
                return;
            }

            listEl.innerHTML = items.map(item => {
                const dateStr = item.created_at
                    ? new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
                    : '-';
                const isOpen = !!openAnswers[item.id];
                return `
                    <div class="bg-black/40 backdrop-blur-xl p-6 rounded-2xl shadow-md border border-white/5">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            ${item.module ? `<span class="text-xs bg-green-600/20 text-green-300 border border-green-500/30 px-2.5 py-0.5 rounded-full">🌱 ${escapeHtml(item.module.title)}</span>` : ''}
                            ${item.answer ? `<span class="text-xs bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-full">✓ Terjawab</span>` : ''}
                        </div>
                        <p class="text-gray-200">${escapeHtml(item.content)}</p>
                        <p class="mt-2 text-xs text-gray-500 italic">Diposting pada ${dateStr}</p>
                        <button type="button" data-toggle-id="${item.id}" class="toggle-ans-btn mt-4 text-green-400 hover:text-green-300 transition-colors text-sm">
                            ${isOpen ? 'Sembunyikan Jawaban ▲' : 'Lihat Jawaban ▼'}
                        </button>
                        <div id="ans-box-${item.id}" class="${isOpen ? '' : 'hidden'} mt-4 bg-black/30 p-4 rounded-xl">
                            <p class="text-gray-300 italic">${item.answer ? escapeHtml(item.answer) : 'Belum ada jawaban dari admin.'}</p>
                        </div>
                    </div>`;
            }).join('');

            document.querySelectorAll('.toggle-ans-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.toggleId;
                    openAnswers[id] = !openAnswers[id];
                    const box = document.getElementById(`ans-box-${id}`);
                    if (box) box.classList.toggle('hidden', !openAnswers[id]);
                    btn.textContent = openAnswers[id] ? 'Sembunyikan Jawaban ▲' : 'Lihat Jawaban ▼';
                });
            });
        } catch {
            listEl.innerHTML = '<p class="text-center text-rose-400">Gagal memuat diskusi.</p>';
        }
    }

    document.getElementById('open-forum-modal')?.addEventListener('click', () => modal.classList.remove('hidden'));
    document.getElementById('close-forum-modal')?.addEventListener('click', () => modal.classList.add('hidden'));
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });

    let searchTimer = null;
    searchEl?.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => fetchDiscussions(e.target.value.trim()), 300);
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengirim...';

        try {
            const payload = { content: contentInput.value.trim() };
            if (moduleSelect.value) payload.module_id = parseInt(moduleSelect.value, 10);

            const res = await window.AgriLens.apiFetch('/api/discussions', {
                method: 'POST',
                body: JSON.stringify(payload),
                redirectOnUnauthorized: false,
            });
            const data = await res.json();

            if (res.ok && data.success) {
                modal.classList.add('hidden');
                contentInput.value = '';
                moduleSelect.value = '';
                fetchDiscussions(searchEl.value.trim());
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                errorBox.textContent = firstErr || data.message || 'Gagal memposting pertanyaan.';
                errorBox.classList.remove('hidden');
            }
        } catch {
            errorBox.textContent = 'Terjadi kesalahan koneksi ke server.';
            errorBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim Pertanyaan';
        }
    });

    loadModules();
    fetchDiscussions();
});
</script>
@endpush

