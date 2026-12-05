@extends('layouts.admin')

@section('title', 'Content Management - AgriLens Admin')

@section('content')
<main class="flex-1 p-6 lg:p-12 max-w-7xl mx-auto w-full">
    {{-- Top Header --}}
    <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex items-center gap-4">
            <button id="open-sidebar-btn" type="button" class="xl:hidden w-12 h-12 bg-[#111827] border border-white/10 rounded-xl flex items-center justify-center text-xl">
                ☰
            </button>
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-1 md:mb-2 tracking-tight">Dashboard</h2>
                <div class="flex items-center gap-2 text-slate-400 text-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Content Management
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button id="add-content-btn" type="button"
                    class="group relative bg-emerald-500 hover:bg-emerald-400 text-slate-900 px-8 py-4 rounded-2xl font-black transition-all shadow-xl shadow-emerald-500/20 active:scale-95 overflow-hidden">
                <span class="relative z-10 flex items-center gap-2">
                    <span class="text-xl font-normal">+</span> Add New Content
                </span>
            </button>
        </div>
    </header>

    {{-- Stats Row --}}
    <div id="stats-row" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12"></div>

    {{-- Tab Navigation --}}
    <div id="tab-nav" class="bg-[#111827] p-2 rounded-2xl border border-white/5 flex flex-wrap gap-2 mb-8"></div>

    {{-- Main Content Table --}}
    <section class="bg-[#111827] rounded-3xl border border-white/5 shadow-2xl overflow-hidden">
        <div class="p-8 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white/[0.02]">
            <h3 class="text-xl font-bold text-white flex items-center gap-3">
                <span class="w-1.5 h-6 rounded-full bg-emerald-500"></span>
                <span id="table-heading">Current Modules List</span>
            </h3>
            <div class="relative group w-full sm:w-auto">
                <input id="admin-search" type="text" placeholder="Search content..."
                       class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 w-full sm:w-64 transition-all text-white">
                <span class="absolute right-3 top-2.5 opacity-30">🔍</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-white/[0.01] text-slate-500 text-xs uppercase tracking-widest font-black">
                        <th class="px-8 py-5"># ID</th>
                        <th class="px-8 py-5">Main Content</th>
                        <th class="px-8 py-5">Information</th>
                        <th class="px-8 py-5 text-right">Operations</th>
                    </tr>
                </thead>
                <tbody id="content-table-body" class="divide-y divide-white/[0.03]"></tbody>
            </table>
        </div>

        <div id="table-footer" class="p-6 bg-white/[0.01] border-t border-white/5 text-center text-xs text-slate-600 font-bold">
            AgriLens Admin Control Panel
        </div>
    </section>
</main>

{{-- CRUD MODAL --}}
<div id="crud-modal" class="hidden fixed inset-0 bg-[#0a0f1c]/90 backdrop-blur-xl flex items-center justify-center p-4 z-[200]">
    <div class="bg-[#111827] p-8 rounded-[2.5rem] w-full max-w-2xl border border-white/10 shadow-3xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 id="modal-title" class="text-3xl font-black text-white tracking-tight">Add New Content</h3>
                <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Management System</p>
            </div>
            <button id="close-modal-btn" type="button" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-rose-500/20 hover:text-rose-400 transition-all">✕</button>
        </div>

        <div id="modal-error" class="hidden bg-rose-500/10 border border-rose-500/30 text-rose-300 px-4 py-3 rounded-xl mb-5 text-sm"></div>

        <form id="crud-form" class="space-y-6">
            <div id="modal-fields"></div>

            <div class="pt-6 border-t border-white/5 flex gap-4">
                <button id="modal-submit-btn" type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-400 text-slate-900 py-4 rounded-2xl font-black transition-all shadow-xl shadow-emerald-500/20 active:scale-95">
                    Save Changes
                </button>
                <button id="modal-cancel-btn" type="button" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-black border border-white/10 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const TABS = [
        { id: 'modules', label: 'E-Learning Modules', short: 'Modules', icon: '📚' },
        { id: 'news', label: 'Agricultural News', short: 'News', icon: '📰' },
        { id: 'discussions', label: 'Forum Discussions', short: 'Discussions', icon: '💬' },
    ];

    let activeTab = 'modules';
    let allData = { modules: [], news: [], discussions: [] };
    let searchTerm = '';
    let modalMode = 'add';
    let selectedItem = null;

    const statsRow = document.getElementById('stats-row');
    const tabNav = document.getElementById('tab-nav');
    const tableHeading = document.getElementById('table-heading');
    const tableBody = document.getElementById('content-table-body');
    const tableFooter = document.getElementById('table-footer');
    const searchInput = document.getElementById('admin-search');
    const addBtn = document.getElementById('add-content-btn');

    const modal = document.getElementById('crud-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalFields = document.getElementById('modal-fields');
    const modalError = document.getElementById('modal-error');
    const modalSubmitBtn = document.getElementById('modal-submit-btn');
    const crudForm = document.getElementById('crud-form');

    document.getElementById('open-sidebar-btn')?.addEventListener('click', () => window.openAdminSidebar?.());
    document.getElementById('close-modal-btn')?.addEventListener('click', closeModal);
    document.getElementById('modal-cancel-btn')?.addEventListener('click', closeModal);
    addBtn?.addEventListener('click', () => openModal('add', null));

    searchInput?.addEventListener('input', (e) => {
        searchTerm = e.target.value.trim().toLowerCase();
        renderTable();
    });

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
    }

    function getThumbUrl(item) {
        if (!item.image) return null;
        if (item.image.includes('youtu.be/')) {
            const vid = item.image.split('youtu.be/')[1].split('?')[0];
            return `https://img.youtube.com/vi/${vid}/hqdefault.jpg`;
        }
        if (item.image.includes('youtube.com/watch')) {
            try {
                const vid = new URL(item.image).searchParams.get('v');
                if (vid) return `https://img.youtube.com/vi/${vid}/hqdefault.jpg`;
            } catch {}
        }
        return item.image;
    }

    async function fetchAllData() {
        tableBody.innerHTML = `<tr><td colspan="4" class="px-8 py-20 text-center text-slate-500 font-bold">Synchronizing Data...</td></tr>`;
        try {
            const [modRes, newsRes, discRes] = await Promise.all([
                window.AgriLens.apiFetch('/api/modules'),
                window.AgriLens.apiFetch('/api/news'),
                window.AgriLens.apiFetch('/api/discussions'),
            ]);
            const [modJson, newsJson, discJson] = await Promise.all([modRes.json(), newsRes.json(), discRes.json()]);
            allData = {
                modules: modJson.data || [],
                news: newsJson.data || [],
                discussions: discJson.data || [],
            };
        } catch (err) {
            console.error('Failed to fetch data', err);
        }
        renderAll();
    }

    function renderAll() {
        renderStats();
        renderTabs();
        renderTable();
        addBtn.classList.toggle('hidden', activeTab === 'discussions');
    }

    function renderStats() {
        statsRow.innerHTML = TABS.map(tab => `
            <div class="p-6 rounded-3xl border transition-all duration-500 ${activeTab === tab.id ? 'bg-emerald-500/10 border-emerald-500/30 shadow-lg shadow-emerald-500/5' : 'bg-[#111827] border-white/5 opacity-80'}">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-2xl">${tab.icon}</span>
                    <span class="text-xs font-bold px-2 py-1 rounded-md ${activeTab === tab.id ? 'bg-emerald-500 text-slate-900' : 'bg-slate-800 text-slate-400'}">
                        ${activeTab === tab.id ? 'Viewing' : 'Active'}
                    </span>
                </div>
                <h3 class="text-slate-400 text-sm font-bold mb-1">${tab.short}</h3>
                <p class="text-3xl font-black text-white">${allData[tab.id].length}</p>
            </div>`).join('');
    }

    function renderTabs() {
        tabNav.innerHTML = TABS.map(tab => `
            <button type="button" data-tab="${tab.id}"
                class="tab-btn flex-1 min-w-[120px] px-4 py-3 rounded-xl font-bold transition-all ${activeTab === tab.id ? 'bg-emerald-500 text-slate-900 shadow-lg shadow-emerald-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5'}">
                ${tab.short}
            </button>`).join('');

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                activeTab = btn.dataset.tab;
                renderAll();
            });
        });
    }

    function renderTable() {
        tableHeading.textContent = `Current ${activeTab.charAt(0).toUpperCase() + activeTab.slice(1)} List`;
        let rows = allData[activeTab] || [];

        if (searchTerm) {
            rows = rows.filter(item =>
                (item.title || '').toLowerCase().includes(searchTerm) ||
                (item.content || '').toLowerCase().includes(searchTerm) ||
                (item.category || '').toLowerCase().includes(searchTerm) ||
                (item.short_desc || '').toLowerCase().includes(searchTerm)
            );
        }

        tableFooter.textContent = `Showing ${rows.length} entries • AgriLens Admin Control Panel`;

        if (rows.length === 0) {
            tableBody.innerHTML = `
                <tr><td colspan="4" class="px-8 py-20 text-center">
                    <div class="text-6xl mb-4">📭</div>
                    <p class="text-slate-400 font-bold">No entries found in this category.</p>
                </td></tr>`;
            return;
        }

        tableBody.innerHTML = rows.map(item => {
            const thumb = getThumbUrl(item);
            const titleText = item.title || item.content || 'Untitled Content';
            const subText = item.short_desc || (item.long_desc ? item.long_desc.substring(0, 100) : '');
            const infoBadge = item.category || (item.module ? item.module.title : 'General');

            return `
                <tr class="group hover:bg-white/[0.02] transition-colors">
                    <td class="px-8 py-6 text-slate-500 font-mono text-sm">#${String(item.id).padStart(3, '0')}</td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            ${(activeTab === 'modules' || activeTab === 'news') ? `
                                <div class="w-16 h-16 rounded-xl bg-slate-800 border border-white/10 overflow-hidden flex-shrink-0">
                                    ${thumb ? `<img src="${escapeHtml(thumb)}" alt="Thumbnail" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/400x400/1e293b/4ade80?text=AgriLens'">` : `<div class="w-full h-full flex items-center justify-center text-xs text-slate-600">N/A</div>`}
                                </div>` : ''}
                            <div class="flex flex-col">
                                <span class="text-white font-bold text-lg leading-tight group-hover:text-emerald-400 transition-colors">${escapeHtml(titleText)}</span>
                                <span class="text-slate-500 text-xs mt-1 italic line-clamp-1 max-w-md">${escapeHtml(subText)}</span>
                                ${item.user ? `<span class="text-[11px] text-slate-500 mt-1">By ${escapeHtml(item.user.name)}</span>` : ''}
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex flex-col gap-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-800 text-slate-300 text-xs font-bold border border-white/5 w-fit">
                                ${escapeHtml(infoBadge)}
                            </span>
                            ${activeTab === 'news' && item.post_date ? `<span class="text-[10px] text-slate-500 font-mono ml-1">📅 ${escapeHtml(String(item.post_date).split('T')[0])}</span>` : ''}
                            ${activeTab === 'discussions' && item.answer ? `<span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-400 text-[10px] font-black uppercase tracking-widest border border-emerald-500/10 w-fit">Answered</span>` : ''}
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex justify-end gap-2">
                            <button type="button" data-edit-id="${item.id}" class="edit-btn flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-white rounded-xl text-sm font-bold transition-all border border-white/10">
                                <span>✏️</span> ${activeTab === 'discussions' ? 'Reply' : 'Edit'}
                            </button>
                            <button type="button" data-delete-id="${item.id}" class="delete-btn flex items-center gap-2 px-4 py-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 rounded-xl text-sm font-bold transition-all border border-rose-500/20">
                                <span>🗑️</span> Delete
                            </button>
                        </div>
                    </td>
                </tr>`;
        }).join('');

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = parseInt(btn.dataset.editId, 10);
                const item = allData[activeTab].find(x => x.id === id);
                if (item) openModal('edit', item);
            });
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', () => handleDelete(parseInt(btn.dataset.deleteId, 10)));
        });
    }

    async function handleDelete(id) {
        if (!window.confirm('Apakah Anda yakin ingin menghapus data ini?')) return;
        try {
            const res = await window.AgriLens.apiFetch(`/api/${activeTab}/${id}`, { method: 'DELETE' });
            const json = await res.json();
            if (res.ok && json.success) {
                fetchAllData();
            } else {
                alert(json.message || 'Gagal menghapus data.');
            }
        } catch {
            alert('Terjadi kesalahan koneksi.');
        }
    }

    function openModal(mode, item) {
        modalMode = mode;
        selectedItem = item;
        modalError.classList.add('hidden');
        modalTitle.textContent = `${mode === 'add' ? 'Add New' : 'Manage'} ${activeTab}`;
        modalSubmitBtn.textContent = mode === 'add' ? 'Confirm Addition' : 'Save Changes';
        renderModalFields(item || {});
        modal.classList.remove('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
    }

    function renderModalFields(item) {
        if (activeTab === 'modules') {
            const cat = item.category || '';
            modalFields.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Title</label>
                        <input name="title" type="text" required value="${escapeHtml(item.title || '')}" placeholder="Judul modul..."
                               class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none focus:ring-2 ring-emerald-500/50 text-white">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Category</label>
                        <select id="mod-category-select" name="category" required class="w-full bg-[#1a2332] border border-white/10 p-4 rounded-2xl outline-none focus:ring-2 ring-emerald-500/50 text-white">
                            <option value="" ${!cat ? 'selected' : ''} disabled>-- Pilih Kategori --</option>
                            <option value="Panduan Menanam" ${cat === 'Panduan Menanam' ? 'selected' : ''}>Panduan Menanam</option>
                            <option value="Panduan Membuat Pupuk" ${cat === 'Panduan Membuat Pupuk' ? 'selected' : ''}>Panduan Membuat Pupuk</option>
                        </select>
                    </div>
                    <div id="mod-dynamic-fields" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                </div>`;

            const renderModuleCategoryFields = (selectedCat) => {
                const dyn = document.getElementById('mod-dynamic-fields');
                if (!selectedCat) {
                    dyn.innerHTML = `<div class="md:col-span-2 p-6 rounded-2xl border border-dashed border-white/10 text-center text-slate-500 text-sm font-bold">☝️ Pilih kategori terlebih dahulu</div>`;
                    return;
                }
                if (selectedCat === 'Panduan Menanam') {
                    dyn.innerHTML = `
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Image Upload (JPG/PNG/WebP)</label>
                            <input name="image" type="file" accept="image/*" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-500 file:text-slate-900 file:font-bold cursor-pointer">
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Dokumen Panduan (Opsional: PDF/DOCX)</label>
                            <input name="document" type="file" accept=".pdf,.doc,.docx,.txt" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-white/10 file:text-white file:font-bold cursor-pointer">
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Short Description</label>
                            <textarea name="short_desc" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.short_desc || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Long Description</label>
                            <textarea name="long_desc" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-28 text-white">${escapeHtml(item.long_desc || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Benefits</label>
                            <textarea name="benefits" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.benefits || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Planting Steps</label>
                            <textarea name="planting_steps" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.planting_steps || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Care Tips</label>
                            <textarea name="care_tips" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.care_tips || '')}</textarea>
                        </div>`;
                } else {
                    dyn.innerHTML = `
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">YouTube Link</label>
                            <input name="image" type="url" required value="${escapeHtml(item.image || '')}" placeholder="https://www.youtube.com/watch?v=..."
                                   class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none text-white">
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Dokumen Panduan (Opsional: PDF/DOCX)</label>
                            <input name="document" type="file" accept=".pdf,.doc,.docx,.txt" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-white/10 file:text-white file:font-bold cursor-pointer">
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Description</label>
                            <textarea name="long_desc" required class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-28 text-white">${escapeHtml(item.long_desc || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Ingredients</label>
                            <textarea name="benefits" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.benefits || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Tools</label>
                            <textarea name="care_tips" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-24 text-white">${escapeHtml(item.care_tips || '')}</textarea>
                        </div>
                        <div class="flex flex-col gap-1 md:col-span-2">
                            <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Making Steps</label>
                            <textarea name="planting_steps" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-28 text-white">${escapeHtml(item.planting_steps || '')}</textarea>
                        </div>`;
                }
            };

            renderModuleCategoryFields(cat);
            document.getElementById('mod-category-select')?.addEventListener('change', (e) => renderModuleCategoryFields(e.target.value));
        } else if (activeTab === 'news') {
            const cat = item.category || '';
            const postDate = item.post_date ? String(item.post_date).split('T')[0] : '';
            modalFields.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Title</label>
                        <input name="title" type="text" required value="${escapeHtml(item.title || '')}" placeholder="Judul berita..."
                               class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none text-white">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Category</label>
                        <select name="category" required class="w-full bg-[#1a2332] border border-white/10 p-4 rounded-2xl outline-none text-white">
                            <option value="" ${!cat ? 'selected' : ''} disabled>-- Pilih Kategori --</option>
                            <option value="Teknologi" ${cat === 'Teknologi' ? 'selected' : ''}>Teknologi</option>
                            <option value="Harga Pasar" ${cat === 'Harga Pasar' ? 'selected' : ''}>Harga Pasar</option>
                            <option value="Cuaca & Iklim" ${cat === 'Cuaca & Iklim' ? 'selected' : ''}>Cuaca & Iklim</option>
                            <option value="Hama & Penyakit" ${cat === 'Hama & Penyakit' ? 'selected' : ''}>Hama & Penyakit</option>
                            <option value="Kebijakan Pertanian" ${cat === 'Kebijakan Pertanian' ? 'selected' : ''}>Kebijakan Pertanian</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Post Date</label>
                        <input name="post_date" type="date" required value="${escapeHtml(postDate)}"
                               class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none text-white">
                    </div>
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Image Upload</label>
                        <input name="image" type="file" accept="image/*" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-500 file:text-slate-900 file:font-bold cursor-pointer">
                    </div>
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Lampiran Dokumen (Opsional: PDF/DOCX)</label>
                        <input name="document" type="file" accept=".pdf,.doc,.docx,.txt" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-white/10 file:text-white file:font-bold cursor-pointer">
                    </div>
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-xs text-slate-400 font-bold uppercase tracking-wider px-1">Description</label>
                        <textarea name="long_desc" required class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl outline-none h-32 text-white">${escapeHtml(item.long_desc || '')}</textarea>
                    </div>
                </div>`;
        } else {
            modalFields.innerHTML = `
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1 block mb-1">Discussion Content</label>
                        <textarea name="content" readonly class="w-full border border-white/10 p-4 rounded-2xl outline-none h-32 bg-white/[0.02] text-slate-400 cursor-not-allowed">${escapeHtml(item.content || '')}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-black text-emerald-500 uppercase tracking-widest ml-1 block mb-1">Official Answer / Solution</label>
                        <textarea name="answer" placeholder="Write the verified solution here..." class="w-full bg-emerald-500/5 border border-emerald-500/20 p-4 rounded-2xl outline-none h-32 text-white font-bold">${escapeHtml(item.answer || '')}</textarea>
                    </div>
                </div>`;
        }
    }

    crudForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        modalError.classList.add('hidden');
        modalSubmitBtn.disabled = true;
        const originalText = modalSubmitBtn.textContent;
        modalSubmitBtn.textContent = 'Processing...';

        try {
            const url = modalMode === 'add' ? `/api/${activeTab}` : `/api/${activeTab}/${selectedItem.id}`;
            let res;

            if (activeTab === 'modules' || activeTab === 'news') {
                const formData = new FormData(crudForm);
                if (modalMode === 'edit') {
                    formData.append('_method', 'PUT');
                }
                // Remove empty file inputs so Laravel doesn't try validating empty string as file
                ['image', 'document'].forEach(field => {
                    const input = crudForm.querySelector(`input[type="file"][name="${field}"]`);
                    if (input && input.files.length === 0) {
                        formData.delete(field);
                    }
                });
                res = await window.AgriLens.apiFetch(url, {
                    method: 'POST',
                    body: formData,
                });
            } else {
                const payload = {
                    answer: crudForm.querySelector('[name="answer"]').value,
                };
                res = await window.AgriLens.apiFetch(url, {
                    method: 'PUT',
                    body: JSON.stringify(payload),
                });
            }

            const result = await res.json();
            if (res.ok && result.success) {
                closeModal();
                fetchAllData();
            } else {
                const firstErr = result.errors ? Object.values(result.errors).flat()[0] : null;
                modalError.textContent = firstErr || result.message || result.error || 'Gagal menyimpan data.';
                modalError.classList.remove('hidden');
            }
        } catch {
            modalError.textContent = 'Terjadi kesalahan koneksi ke server.';
            modalError.classList.remove('hidden');
        } finally {
            modalSubmitBtn.disabled = false;
            modalSubmitBtn.textContent = originalText;
        }
    });

    fetchAllData();
});
</script>
@endpush

