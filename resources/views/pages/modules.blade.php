@extends('layouts.app')

@section('title', 'Module Edukasi - AgriLens')

@php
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
        return 'https://placehold.co/400x600/1e293b/4ade80?text=Module';
    };
@endphp

@section('content')
<main class="container mx-auto px-6 py-12">
    {{-- Hero --}}
    <div class="bg-black/40 backdrop-blur-xl p-12 rounded-3xl shadow-2xl mb-12 text-center">
        <h1 class="text-5xl font-bold text-white">Module Edukasi Pertanian</h1>
        <p class="mt-4 text-gray-300 max-w-2xl mx-auto">
            Pelajari teknik menanam berbagai jenis tanaman pangan dengan panduan ahli dari AgriLens.
        </p>
    </div>

    {{-- Panduan Menanam --}}
    <h2 class="text-4xl font-bold text-center text-white mb-10">
        Pilih <span class="text-green-400">Panduan Menanam</span>
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
        @forelse ($tanaman as $module)
            @php
                $imgSrc = $module->image ?: 'https://placehold.co/400x600/1e293b/4ade80?text=Module';
            @endphp
            <a href="{{ route('modules.show', $module->id) }}"
               class="group relative overflow-hidden rounded-3xl shadow-2xl border border-green-400/20 hover:border-green-400/60 transition duration-500">
                <img src="{{ $imgSrc }}" alt="{{ $module->title }}"
                     class="w-full h-56 object-cover transition duration-500 group-hover:scale-110 opacity-80"
                     onerror="this.onerror=null;this.src='https://placehold.co/400x600/1e293b/4ade80?text=Module';">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                <div class="absolute bottom-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1 group-hover:text-green-400 transition line-clamp-1">
                        {{ $module->title }}
                    </h3>
                    <p class="text-gray-300 text-sm line-clamp-2">{{ $module->short_desc ?: $module->long_desc }}</p>
                </div>
            </a>
        @empty
            <p class="text-center text-gray-400 col-span-full">Belum ada modul.</p>
        @endforelse
    </div>

    {{-- Panduan Membuat Pupuk --}}
    <h2 class="text-4xl font-bold text-center text-white mb-10 mt-20">
        Pilih <span class="text-green-400">Panduan Membuat Pupuk</span>
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
        @forelse ($pupuk as $module)
            <a href="{{ route('modules.show', $module->id) }}"
               class="group relative overflow-hidden rounded-3xl shadow-2xl border border-green-400/20 hover:border-green-400/60 transition duration-500">
                <img src="{{ $youtubeThumb($module->image) }}" alt="{{ $module->title }}"
                     class="w-full h-56 object-cover transition duration-500 group-hover:scale-110 opacity-80"
                     onerror="this.onerror=null;this.src='https://placehold.co/400x600/1e293b/4ade80?text=Module';">
                <div class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-lg flex items-center gap-1">
                    ▶ Video
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                <div class="absolute bottom-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1 group-hover:text-green-400 transition line-clamp-1">
                        {{ $module->title }}
                    </h3>
                    <p class="text-gray-300 text-sm line-clamp-2">{{ $module->short_desc ?: $module->long_desc }}</p>
                </div>
            </a>
        @empty
            <p class="text-center text-gray-400 col-span-full">Belum ada modul.</p>
        @endforelse
    </div>
</main>
@endsection

