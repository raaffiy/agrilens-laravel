@extends('layouts.app')

@section('title', 'Quiz & Tantangan - AgriLens')

@push('styles')
<style>
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes popIn {
        0% { transform: scale(0.5); opacity: 0; }
        70% { transform: scale(1.15); }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }
    .slide-up { animation: slideUp 0.4s ease-out forwards; }
    .pop-in { animation: popIn 0.4s cubic-bezier(0.34,1.56,0.64,1) forwards; }
    .shake { animation: shake 0.4s ease; }
</style>
@endpush

@section('content')
<main class="container mx-auto px-4 py-12">
    <section class="text-center mb-10">
        <div class="bg-black/40 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-green-500/20">
            <h1 class="text-4xl md:text-5xl font-bold text-white">🎮 Quiz & Tantangan <span class="text-green-400">AgriLens</span></h1>
            <p class="mt-3 text-gray-300">Uji pengetahuanmu seputar pertanian dan raih skor tertinggi!</p>
        </div>
    </section>

    <div id="quiz-container" class="mx-auto max-w-2xl bg-black/60 border border-green-500/40 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden transition-all duration-500">
        <div id="quiz-root" class="p-10 text-center">
            <div class="text-8xl mb-6">🌾</div>
            <h2 class="text-3xl font-black text-white mb-3">Siap Bertanding?</h2>
            <div class="flex flex-col items-center py-10">
                <div class="w-12 h-12 border-4 border-green-500 border-t-transparent rounded-full animate-spin mb-4"></div>
                <p class="text-gray-400">Menyiapkan soal kuis dari AI...</p>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const TIMER_DURATION = 15;
    const LABELS = ['A', 'B', 'C', 'D'];
    const container = document.getElementById('quiz-container');
    const root = document.getElementById('quiz-root');

    let questions = [];
    let matchingData = [];
    let shuffledAnswers = [];
    let currentIdx = 0;
    let score = 0;
    let correctCount = 0;
    let streak = 0;
    let timeLeft = TIMER_DURATION;
    let timerId = null;
    let isAnswering = false;
    let selectedQ = null;
    let matches = {};
    let isChecking = false;

    function getRating(sc, total) {
        const pct = total ? sc / (total * 2) : 0;
        if (pct >= 0.8) return { stars: 5, msg: 'SEMPURNA! Kamu petani jenius! 🏆', color: 'text-yellow-400', icon: '🏆' };
        if (pct >= 0.6) return { stars: 4, msg: 'Luar biasa! Hampir sempurna! 🌟', color: 'text-green-400', icon: '🎉' };
        if (pct >= 0.4) return { stars: 3, msg: 'Bagus! Terus berlatih! 💪', color: 'text-blue-400', icon: '😊' };
        if (pct >= 0.2) return { stars: 2, msg: 'Lumayan! Masih bisa lebih baik 🌱', color: 'text-orange-400', icon: '🌱' };
        return { stars: 1, msg: 'Jangan menyerah, coba lagi! 🔄', color: 'text-red-400', icon: '💪' };
    }

    async function fetchQuestions() {
        container.className = 'mx-auto max-w-2xl bg-black/60 border border-green-500/40 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden transition-all duration-500';
        root.innerHTML = `
            <div class="p-10 text-center">
                <div class="text-8xl mb-6">🌾</div>
                <h2 class="text-3xl font-black text-white mb-3">Siap Bertanding?</h2>
                <div class="flex flex-col items-center py-10">
                    <div class="w-12 h-12 border-4 border-green-500 border-t-transparent rounded-full animate-spin mb-4"></div>
                    <p class="text-gray-400">Menyiapkan soal kuis dari AI...</p>
                </div>
            </div>`;
        try {
            const res = await fetch('/api/generate-quiz', { headers: { Accept: 'application/json' } });
            const json = await res.json();
            questions = Array.isArray(json) ? json : (json.data || []);
            matchingData = questions.map((q, idx) => ({ q: q.q, a: q.a[q.correct], id: idx }));
            renderStart();
        } catch (err) {
            root.innerHTML = `
                <div class="p-10 text-center">
                    <p class="text-red-400 mb-4">❌ Gagal mengambil data kuis</p>
                    <button id="retry-quiz-btn" class="text-green-400 font-bold underline">Coba Lagi</button>
                </div>`;
            document.getElementById('retry-quiz-btn')?.addEventListener('click', fetchQuestions);
        }
    }

    function renderStart() {
        clearInterval(timerId);
        container.classList.remove('max-w-4xl');
        container.classList.add('max-w-2xl');
        root.innerHTML = `
            <div class="p-10 text-center slide-up">
                <div class="text-8xl mb-6">🌾</div>
                <h2 class="text-3xl font-black text-white mb-3">Siap Bertanding?</h2>
                <p class="text-gray-400 mb-2">Jawab <span class="text-green-400 font-bold">${questions.length} soal</span> dengan benar secepat mungkin!</p>
                <p class="text-gray-500 text-sm mb-8">⏱ Setiap soal punya waktu <strong class="text-yellow-400">${TIMER_DURATION} detik</strong> · 🔥 Jawab beruntun = bonus poin!</p>
                <div class="grid grid-cols-3 gap-4 mb-10">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4"><div class="text-3xl mb-1">⏱</div><div class="text-white font-bold text-sm">Timer</div><div class="text-gray-400 text-xs">${TIMER_DURATION}s / soal</div></div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4"><div class="text-3xl mb-1">🔥</div><div class="text-white font-bold text-sm">Streak</div><div class="text-gray-400 text-xs">Bonus x2</div></div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4"><div class="text-3xl mb-1">⭐</div><div class="text-white font-bold text-sm">Rating</div><div class="text-gray-400 text-xs">5 bintang</div></div>
                </div>
                <button id="start-quiz-btn" class="w-full bg-green-500 hover:bg-green-400 text-black font-black py-4 rounded-2xl text-lg transition-all duration-200 hover:scale-105 shadow-lg shadow-green-500/30">
                    Mulai Kuis! 🚀
                </button>
            </div>`;
        document.getElementById('start-quiz-btn')?.addEventListener('click', () => {
            currentIdx = 0; score = 0; correctCount = 0; streak = 0;
            renderQuestion();
        });
    }

    function renderQuestion() {
        clearInterval(timerId);
        if (currentIdx >= questions.length) {
            renderResult();
            return;
        }
        isAnswering = false;
        timeLeft = TIMER_DURATION;
        const q = questions[currentIdx];
        const r = 28, circ = 2 * Math.PI * r;

        root.innerHTML = `
            <div class="p-8 slide-up relative">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <span class="text-gray-400 text-sm font-bold">${currentIdx + 1} / ${questions.length}</span>
                        ${streak >= 2 ? `<span class="bg-orange-500/20 border border-orange-500/40 text-orange-400 text-xs font-bold px-3 py-1 rounded-full">🔥 ${streak} streak</span>` : ''}
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-green-500/10 border border-green-500/30 px-4 py-2 rounded-xl">
                            <span class="text-green-400 font-black text-lg">${score}</span>
                            <span class="text-gray-500 text-xs ml-1">pts</span>
                        </div>
                        <div class="relative w-20 h-20 flex items-center justify-center">
                            <svg class="absolute -rotate-90" width="72" height="72">
                                <circle cx="36" cy="36" r="${r}" fill="none" stroke="#1f2937" stroke-width="5"></circle>
                                <circle id="timer-circle" cx="36" cy="36" r="${r}" fill="none" stroke="#4ade80" stroke-width="5" stroke-dasharray="${circ}" stroke-dashoffset="0" style="transition: stroke-dashoffset 1s linear, stroke 0.3s"></circle>
                            </svg>
                            <span id="timer-text" class="text-xl font-black text-white z-10">${timeLeft}</span>
                        </div>
                    </div>
                </div>
                <div class="w-full h-1.5 bg-white/10 rounded-full mb-8 overflow-hidden">
                    <div class="h-full bg-green-500 rounded-full transition-all duration-500" style="width: ${(currentIdx / questions.length) * 100}%"></div>
                </div>
                <div class="text-center mb-8">
                    <span class="text-5xl">${q.emoji || '🌿'}</span>
                    <h3 class="text-xl md:text-2xl font-bold text-white mt-4 leading-relaxed">${q.q}</h3>
                </div>
                <div id="options-list" class="grid grid-cols-1 gap-3">
                    ${q.a.map((ans, i) => `
                        <button data-idx="${i}" class="quiz-opt w-full flex items-center gap-4 p-4 rounded-2xl border bg-white/5 border-white/10 hover:bg-white/10 hover:border-green-500/50 hover:scale-[1.02] cursor-pointer transition-all duration-200 text-left">
                            <span class="opt-label w-9 h-9 flex-shrink-0 rounded-xl flex items-center justify-center font-black text-sm bg-white/10 text-gray-300">${LABELS[i]}</span>
                            <span class="text-white font-medium">${ans}</span>
                        </button>
                    `).join('')}
                </div>
                <p id="timeout-msg" class="hidden text-center text-red-400 font-bold mt-4 animate-pulse">⏰ Waktu habis!</p>
            </div>`;

        document.querySelectorAll('.quiz-opt').forEach(btn => {
            btn.addEventListener('click', () => handleAnswer(parseInt(btn.dataset.idx, 10)));
        });

        timerId = setInterval(() => {
            timeLeft--;
            const pct = timeLeft / TIMER_DURATION;
            const circle = document.getElementById('timer-circle');
            const txt = document.getElementById('timer-text');
            if (txt) txt.textContent = Math.max(0, timeLeft);
            if (circle) {
                circle.setAttribute('stroke-dashoffset', String(circ * (1 - pct)));
                circle.setAttribute('stroke', pct > 0.5 ? '#4ade80' : pct > 0.25 ? '#facc15' : '#f87171');
            }
            if (timeLeft <= 0) {
                clearInterval(timerId);
                handleAnswer(-1);
            }
        }, 1000);
    }

    function handleAnswer(selectedIdx) {
        if (isAnswering) return;
        isAnswering = true;
        clearInterval(timerId);
        const q = questions[currentIdx];

        if (selectedIdx === q.correct) {
            correctCount++;
            streak++;
            score += streak >= 3 ? 2 : 1;
        } else {
            streak = 0;
        }

        if (selectedIdx === -1) {
            document.getElementById('timeout-msg')?.classList.remove('hidden');
        }

        document.querySelectorAll('.quiz-opt').forEach((btn, i) => {
            btn.disabled = true;
            const lbl = btn.querySelector('.opt-label');
            if (i === q.correct) {
                btn.className = 'quiz-opt w-full flex items-center gap-4 p-4 rounded-2xl border bg-green-500/20 border-green-400 scale-[1.02] transition-all duration-200 text-left';
                if (lbl) lbl.className = 'opt-label w-9 h-9 flex-shrink-0 rounded-xl flex items-center justify-center font-black text-sm bg-green-500 text-black';
                btn.insertAdjacentHTML('beforeend', '<span class="ml-auto text-green-400 text-xl">✓</span>');
            } else if (i === selectedIdx) {
                btn.className = 'quiz-opt w-full flex items-center gap-4 p-4 rounded-2xl border bg-red-500/20 border-red-400 shake transition-all duration-200 text-left';
                if (lbl) lbl.className = 'opt-label w-9 h-9 flex-shrink-0 rounded-xl flex items-center justify-center font-black text-sm bg-red-500 text-white';
                btn.insertAdjacentHTML('beforeend', '<span class="ml-auto text-red-400 text-xl">✗</span>');
            } else {
                btn.classList.add('opacity-40');
            }
        });

        setTimeout(() => {
            currentIdx++;
            renderQuestion();
        }, 1500);
    }

    function renderResult() {
        const rating = getRating(score, questions.length);
        const starsHtml = [1, 2, 3, 4, 5].map(i => `<span class="text-4xl ${i <= rating.stars ? 'opacity-100' : 'opacity-20'}">⭐</span>`).join('');
        root.innerHTML = `
            <div class="p-10 text-center slide-up">
                <div class="text-7xl mb-4 pop-in">${rating.icon}</div>
                <h2 class="text-3xl font-black text-white mb-2">Kuis Selesai!</h2>
                <p class="text-lg font-bold mb-4 ${rating.color}">${rating.msg}</p>
                <div class="flex justify-center gap-2 my-4">${starsHtml}</div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 mb-8 mt-4">
                    <div class="text-6xl font-black text-green-400 mb-1">${score}</div>
                    <div class="text-gray-400 text-sm">dari maks. ${questions.length * 2} poin</div>
                    <div class="mt-3 text-gray-300 text-sm">Jawaban benar: <span class="text-white font-bold">${correctCount}</span> / ${questions.length}</div>
                </div>
                <div class="flex flex-col gap-3">
                    <button id="start-matching-btn" class="w-full bg-blue-500 hover:bg-blue-400 text-white font-black py-4 rounded-2xl transition-all hover:scale-105 shadow-lg shadow-blue-500/20">
                        🧠 Lanjut Game Pencocokan
                    </button>
                    <button id="play-again-btn" class="w-full bg-white/10 hover:bg-white/20 text-white font-bold py-4 rounded-2xl transition-all border border-white/10">
                        🔄 Main Lagi
                    </button>
                </div>
            </div>`;
        document.getElementById('start-matching-btn')?.addEventListener('click', () => {
            shuffledAnswers = [...matchingData.map(i => ({ text: i.a, id: i.id }))].sort(() => Math.random() - 0.5);
            matches = {}; selectedQ = null; isChecking = false;
            renderMatching();
        });
        document.getElementById('play-again-btn')?.addEventListener('click', fetchQuestions);
    }

    function renderMatching() {
        container.classList.remove('max-w-2xl');
        container.classList.add('max-w-4xl');

        const correctMatches = Object.keys(matches).filter(k => String(matches[k]) === String(k)).length;

        root.innerHTML = `
            <div class="p-8 slide-up">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-black text-white">🧩 Game Pencocokan</h2>
                    <p class="text-gray-400 mt-2 text-sm">Pilih pertanyaan → lalu pilih jawaban yang tepat</p>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <h3 class="text-green-400 font-black text-center text-sm uppercase tracking-widest mb-4">Pertanyaan</h3>
                        ${matchingData.map(item => {
                            const isMatched = matches[item.id] !== undefined;
                            const isCorrect = isChecking && matches[item.id] === item.id;
                            const isWrong = isChecking && isMatched && matches[item.id] !== item.id;
                            const isActive = selectedQ === item.id;
                            const cls = isActive ? 'bg-green-500/20 border-green-400 text-white' :
                                isCorrect ? 'bg-green-500/15 border-green-500/60 text-green-300' :
                                isWrong ? 'bg-red-500/15 border-red-500/60 text-red-300' :
                                isMatched ? 'bg-blue-500/10 border-blue-500/40 text-blue-300' :
                                'bg-white/5 border-white/10 text-gray-300 hover:border-green-500/40';
                            return `<div data-qid="${item.id}" class="match-q p-4 rounded-2xl border cursor-pointer transition-all text-sm font-medium ${cls}">${item.q}</div>`;
                        }).join('')}
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-blue-400 font-black text-center text-sm uppercase tracking-widest mb-4">Jawaban</h3>
                        ${shuffledAnswers.map(item => {
                            const qKey = Object.keys(matches).find(k => matches[k] === item.id);
                            const isMatched = qKey !== undefined;
                            const isCorrect = isChecking && Number(qKey) === item.id;
                            const isWrong = isChecking && isMatched && Number(qKey) !== item.id;
                            const cls = isCorrect ? 'bg-green-500/15 border-green-500/60 text-green-300' :
                                isWrong ? 'bg-red-500/15 border-red-500/60 text-red-300' :
                                isMatched ? 'bg-blue-500/10 border-blue-500/40 text-blue-300' :
                                'bg-white/5 border-white/10 text-gray-300 hover:border-blue-400/60';
                            return `<div data-aid="${item.id}" class="match-a p-4 rounded-2xl border cursor-pointer transition-all text-sm font-medium ${cls}">${item.text}</div>`;
                        }).join('')}
                    </div>
                </div>
                ${isChecking ? `<div class="mt-6 p-4 rounded-2xl text-center font-bold text-lg bg-blue-500/10 border border-blue-500/30 text-blue-300">${correctMatches === matchingData.length ? '🎉 Sempurna! Semua cocok!' : `✨ ${correctMatches} / ${matchingData.length} benar!`}</div>` : ''}
                <div class="flex flex-wrap gap-3 mt-8 justify-center">
                    ${!isChecking ? `<button id="check-match-btn" ${Object.keys(matches).length < matchingData.length ? 'disabled' : ''} class="bg-blue-500 hover:bg-blue-400 disabled:opacity-40 text-white font-black py-3 px-8 rounded-2xl transition-all">Cek Jawaban ✓</button>` : `<button id="reset-match-btn" class="bg-white/10 hover:bg-white/20 text-white font-black py-3 px-8 rounded-2xl border border-white/10">Main Lagi 🔄</button>`}
                    <button id="back-menu-btn" class="bg-green-500/20 hover:bg-green-500/30 text-green-300 font-black py-3 px-8 rounded-2xl border border-green-500/30">Menu Utama 🏠</button>
                </div>
            </div>`;

        document.querySelectorAll('.match-q').forEach(el => {
            el.addEventListener('click', () => {
                if (isChecking) return;
                selectedQ = parseInt(el.dataset.qid, 10);
                renderMatching();
            });
        });
        document.querySelectorAll('.match-a').forEach(el => {
            el.addEventListener('click', () => {
                if (selectedQ === null || isChecking) return;
                matches[selectedQ] = parseInt(el.dataset.aid, 10);
                selectedQ = null;
                renderMatching();
            });
        });
        document.getElementById('check-match-btn')?.addEventListener('click', () => { isChecking = true; renderMatching(); });
        document.getElementById('reset-match-btn')?.addEventListener('click', () => { matches = {}; selectedQ = null; isChecking = false; renderMatching(); });
        document.getElementById('back-menu-btn')?.addEventListener('click', renderStart);
    }

    fetchQuestions();
});
</script>
@endpush

