@extends('layouts.app')

@section('title', 'AgriLens AI - Analisis Tanaman & Tanah')

@section('content')
<main class="container mx-auto px-6 py-14">
    <div class="bg-black/40 backdrop-blur-xl border border-green-500/50 rounded-3xl p-10 shadow-2xl">
        <h2 class="text-3xl font-bold text-center text-green-400 mb-10">
            🔎 AgriLens AI - Analisis Tanaman & Tanah
        </h2>

        <div class="border-2 border-dashed border-green-500/50 rounded-2xl p-10 text-center hover:border-green-400 transition bg-green-500/5">
            <div class="flex flex-col items-center space-y-4">
                <div id="ai-preview-wrap" class="hidden relative w-full max-w-xs h-64 mx-auto rounded-xl overflow-hidden border border-green-500/30">
                    <img id="ai-preview-img" src="" alt="Preview" class="w-full h-full object-cover">
                    <button id="ai-clear-btn" type="button" class="absolute top-2 right-2 bg-red-600 text-white rounded-full p-2 hover:bg-red-500 transition shadow-lg" title="Hapus Gambar">✕</button>
                </div>

                <div id="ai-placeholder-icon" class="w-24 h-24 rounded-full bg-green-500/10 flex items-center justify-center text-5xl border border-green-500/20">
                    🌱
                </div>

                <div class="space-y-2">
                    <p id="ai-file-name" class="text-gray-300 font-medium">Klik tombol di bawah untuk memilih foto</p>
                    <p class="text-gray-500 text-sm italic">Mendukung format JPG, PNG, WebP (maks. 5MB)</p>
                </div>

                <input id="ai-file-input" type="file" accept="image/*" class="hidden">

                <div class="flex flex-col md:flex-row gap-4">
                    <button id="ai-select-btn" type="button" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3 rounded-xl transition border border-white/10">
                        Pilih Foto
                    </button>
                    <button id="ai-analyze-btn" type="button" disabled class="bg-green-600 hover:bg-green-500 text-white font-bold px-10 py-3 rounded-xl transition transform hover:scale-105 shadow-lg shadow-green-900/20 opacity-50 cursor-not-allowed grayscale">
                        Mulai Analisis
                    </button>
                </div>
            </div>
        </div>

        <div id="ai-error" class="hidden mt-6 bg-red-900/30 border border-red-500/50 text-red-200 p-4 rounded-xl text-center"></div>

        <div class="mt-12">
            <div class="flex items-center gap-2 mb-4">
                <span class="text-2xl">📝</span>
                <h3 class="text-xl font-semibold text-green-400">Hasil Analisis AI:</h3>
            </div>
            <div id="ai-result-box" class="bg-black/40 border border-white/10 rounded-2xl p-8 min-h-[150px] transition-all duration-500">
                <div class="flex flex-col items-center justify-center h-full text-center py-10">
                    <p class="text-gray-500 italic max-w-md">
                        Hasil analisis akan muncul di sini setelah Anda mengunggah foto tanaman atau tanah dan menekan tombol analisis.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('ai-file-input');
    const selectBtn = document.getElementById('ai-select-btn');
    const analyzeBtn = document.getElementById('ai-analyze-btn');
    const clearBtn = document.getElementById('ai-clear-btn');
    const previewWrap = document.getElementById('ai-preview-wrap');
    const previewImg = document.getElementById('ai-preview-img');
    const placeholderIcon = document.getElementById('ai-placeholder-icon');
    const fileNameEl = document.getElementById('ai-file-name');
    const errorEl = document.getElementById('ai-error');
    const resultBox = document.getElementById('ai-result-box');

    let selectedFile = null;

    function resetSelection() {
        selectedFile = null;
        fileInput.value = '';
        previewWrap.classList.add('hidden');
        placeholderIcon.classList.remove('hidden');
        fileNameEl.textContent = 'Klik tombol di bawah untuk memilih foto';
        selectBtn.textContent = 'Pilih Foto';
        analyzeBtn.disabled = true;
        analyzeBtn.classList.add('opacity-50', 'cursor-not-allowed', 'grayscale');
        errorEl.classList.add('hidden');
    }

    selectBtn?.addEventListener('click', () => fileInput.click());
    clearBtn?.addEventListener('click', resetSelection);

    fileInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        selectedFile = file;
        const reader = new FileReader();
        reader.onloadend = () => {
            previewImg.src = reader.result;
            previewWrap.classList.remove('hidden');
            placeholderIcon.classList.add('hidden');
        };
        reader.readAsDataURL(file);
        fileNameEl.textContent = file.name;
        selectBtn.textContent = 'Ganti Foto';
        analyzeBtn.disabled = false;
        analyzeBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'grayscale');
        errorEl.classList.add('hidden');
    });

    analyzeBtn?.addEventListener('click', async () => {
        if (!selectedFile) return;
        analyzeBtn.disabled = true;
        analyzeBtn.textContent = 'Menganalisis...';
        errorEl.classList.add('hidden');
        resultBox.innerHTML = `<div class="flex flex-col items-center justify-center py-10"><p class="text-green-400 animate-pulse font-medium">AI sedang meneliti foto Anda, harap tunggu...</p></div>`;

        try {
            const formData = new FormData();
            formData.append('image', selectedFile);

            const res = await fetch('/api/analyze-image', {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: formData,
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.error || data.message || 'Gagal menganalisis gambar.');
                throw new Error(msg);
            }

            if (data.text && data.text.includes('ERROR: BUKAN_TANAMAN_ATAU_TANAH')) {
                errorEl.textContent = '⚠️ Gambar yang diunggah harus berupa tanaman atau tanah.';
                errorEl.classList.remove('hidden');
                resultBox.innerHTML = '<p class="text-center text-gray-500 italic py-10">Silakan unggah foto tanaman atau tanah yang valid.</p>';
            } else {
                const div = document.createElement('div');
                div.className = 'text-gray-200 text-lg leading-relaxed whitespace-pre-line';
                div.textContent = data.text;
                resultBox.innerHTML = '';
                resultBox.appendChild(div);
            }
        } catch (err) {
            errorEl.textContent = `⚠️ ${err.message}`;
            errorEl.classList.remove('hidden');
            resultBox.innerHTML = '<p class="text-center text-gray-500 italic py-10">Analisis gagal dijalankan.</p>';
        } finally {
            analyzeBtn.disabled = false;
            analyzeBtn.textContent = 'Mulai Analisis';
        }
    });
});
</script>
@endpush

