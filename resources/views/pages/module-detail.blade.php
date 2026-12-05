@extends('layouts.app')

@section('title', ($module ? $module->title . ' - ' : '') . 'Detail Modul - AgriLens')

@push('styles')
<style>
    @keyframes fade-in-right {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fade-in-left {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-fade-in-right { animation: fade-in-right 0.8s ease-out forwards; }
    .animate-fade-in-left { animation: fade-in-left 0.8s ease-out forwards; }
</style>
@endpush

@php
    $isYouTube = fn (?string $url): bool => $url && (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be'));
    $embedUrl = function (?string $url): string {
        if ($url && str_contains($url, 'youtu.be/')) {
            $id = explode('?', explode('youtu.be/', $url)[1])[0];
            return "https://www.youtube.com/embed/{$id}";
        }
        if ($url && str_contains($url, 'youtube.com/watch')) {
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $q);
            if (!empty($q['v'])) {
                return "https://www.youtube.com/embed/{$q['v']}";
            }
        }
        return $url ?? '';
    };
    $youtubeThumb = function (?string $url): string {
        if ($url && str_contains($url, 'youtu.be/')) {
            $id = explode('?', explode('youtu.be/', $url)[1])[0];
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }
        if ($url && str_contains($url, 'youtube.com/watch')) {
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $q);
            if (!empty($q['v'])) {
                return "https://img.youtube.com/vi/{$q['v']}/hqdefault.jpg";
            }
        }
        return $url ?: 'https://placehold.co/600x400/1e293b/4ade80?text=AgriLens';
    };
@endphp

@section('content')
@if (!$module)
    <div class="min-h-screen flex flex-col items-center justify-center gap-6 text-white p-6 text-center">
        <div class="text-8xl">🏜️</div>
        <h1 class="text-3xl font-bold">Modul Tidak Ditemukan</h1>
        <p class="text-gray-400">Maaf, panduan yang Anda cari tidak tersedia atau telah dihapus.</p>
        <a href="{{ route('modules.index') }}" class="bg-green-600 hover:bg-green-500 text-white px-10 py-4 rounded-2xl font-semibold transition">
            Kembali ke Edukasi
        </a>
    </div>
@else
    <header class="relative bg-black/30 backdrop-blur-xl border-b-2 border-green-500/30">
        <div class="container mx-auto px-6 md:px-20 py-12 grid md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left animate-fade-in-right">
                <h1 class="text-5xl lg:text-6xl font-extrabold text-white leading-tight drop-shadow-lg">
                    Panduan Lengkap Membuat
                    <span class="text-green-400 block">{{ $module->title }}</span>
                </h1>
                <p class="text-gray-300 mt-4 text-lg max-w-lg mx-auto md:mx-0">
                    {{ $module->short_desc }}
                </p>
                @if ($module->document)
                    <div class="mt-6">
                        <a href="{{ $module->document }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 hover:bg-emerald-500/30 px-5 py-2.5 rounded-xl font-semibold text-sm transition">
                            📄 Unduh Dokumen Panduan
                        </a>
                    </div>
                @endif
            </div>

            <div class="flex justify-center items-center animate-fade-in-left">
                <div class="relative w-full max-w-sm h-80 rounded-3xl overflow-hidden shadow-2xl border-4 border-green-500/30 group">
                    @if ($module->category === 'Panduan Membuat Pupuk' && $isYouTube($module->image))
                        <iframe class="w-full h-full"
                                src="{{ $embedUrl($module->image) }}"
                                title="{{ $module->title }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    @else
                        <img src="{{ $module->image ?: 'https://placehold.co/800x800/1e293b/4ade80?text=AgriLens' }}"
                             alt="Ilustrasi {{ $module->title }}"
                             class="w-full h-full object-cover transition duration-500 transform group-hover:scale-110"
                             onerror="this.onerror=null;this.src='https://placehold.co/800x800/1e293b/4ade80?text=AgriLens';">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        @if ($module->category)
                            <div class="absolute bottom-4 left-4 p-2 bg-black/50 backdrop-blur-lg rounded-xl">
                                <p class="text-sm text-white font-semibold">🌱 {{ $module->category }}</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-14">
        <div class="bg-black/40 backdrop-blur-xl border border-green-500/40 rounded-3xl p-10 shadow-2xl">
            @if ($module->long_desc)
                <h2 class="text-2xl font-bold mb-4 text-green-400">Deskripsi Panduan</h2>
                <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $module->long_desc }}</p>
            @endif

            @if ($module->benefits)
                <h2 class="text-2xl font-bold mt-10 mb-4 text-green-400">
                    {{ $module->category === 'Panduan Membuat Pupuk' ? 'Bahan-bahan' : 'Manfaat' }}
                </h2>
                <div class="border border-green-500/20 p-6 rounded-xl">
                    <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $module->benefits }}</p>
                </div>
            @endif

            @if ($module->planting_steps)
                <h2 class="text-2xl font-bold mt-10 mb-4 text-green-400">Langkah-langkah</h2>
                <div class="border border-green-500/20 p-6 rounded-xl">
                    <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $module->planting_steps }}</p>
                </div>
            @endif

            @if ($module->care_tips)
                <h2 class="text-2xl font-bold mt-10 mb-4 text-green-400">
                    {{ $module->category === 'Panduan Membuat Pupuk' ? 'Alat yang Dibutuhkan' : 'Tips Perawatan' }}
                </h2>
                <div class="bg-gray-800/40 border border-green-500/20 p-6 rounded-xl">
                    <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $module->care_tips }}</p>
                </div>
            @endif

            <div class="text-center mt-12">
                <a href="{{ route('modules.index') }}"
                   class="bg-green-600 hover:bg-green-500 text-white px-8 py-3 rounded-xl font-semibold transition inline-block">
                    ← Kembali ke Daftar Modul
                </a>
            </div>
        </div>

        @if ($relatedModules->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-3xl font-bold text-center mb-10 text-white">
                    Modul <span class="text-green-400">Terkait</span>
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach ($relatedModules as $rel)
                        @php
                            $relImg = $rel->category === 'Panduan Membuat Pupuk' && $isYouTube($rel->image)
                                ? $youtubeThumb($rel->image)
                                : ($rel->image ?: 'https://placehold.co/600x400/1e293b/4ade80?text=AgriLens');
                        @endphp
                        <a href="{{ route('modules.show', $rel->id) }}"
                           class="group relative rounded-3xl overflow-hidden shadow-lg border border-green-500/20 hover:border-green-500/60 transition duration-500">
                            <img src="{{ $relImg }}" alt="{{ $rel->title }}"
                                 class="w-full h-56 object-cover group-hover:scale-110 transition duration-500 opacity-80"
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/1e293b/4ade80?text=AgriLens';">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <div class="absolute bottom-0 p-6">
                                <h3 class="text-xl font-bold text-white group-hover:text-green-400 transition">{{ $rel->title }}</h3>
                                <p class="text-gray-300 text-sm line-clamp-2">{{ $rel->short_desc }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endif
@endsection

