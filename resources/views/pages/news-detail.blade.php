@extends('layouts.app')

@section('title', ($news ? $news->title . ' - ' : '') . 'Detail Berita - AgriLens')

@php
    $badgeColor = fn (string $cat): string => match ($cat) {
        'Harga Pasar' => 'bg-green-600',
        'Cuaca & Iklim' => 'bg-yellow-600',
        'Hama dan Penyakit', 'Hama & Penyakit' => 'bg-red-600',
        'Teknologi' => 'bg-blue-600',
        default => 'bg-gray-600',
    };
@endphp

@section('content')
@if (!$news)
    <div class="min-h-screen flex flex-col items-center justify-center gap-6 text-white p-6 text-center">
        <div class="text-8xl">📭</div>
        <h1 class="text-3xl font-bold">Berita Tidak Ditemukan</h1>
        <p class="text-gray-400">Maaf, berita yang Anda cari tidak tersedia atau telah dihapus.</p>
        <a href="{{ route('news.index') }}" class="bg-green-600 hover:bg-green-500 text-white px-10 py-4 rounded-2xl font-semibold transition">
            Kembali ke Daftar Berita
        </a>
    </div>
@else
    <main class="container mx-auto px-6 py-12 max-w-5xl">
        <div class="bg-black/40 backdrop-blur-xl border border-green-600 rounded-3xl shadow-xl overflow-hidden">
            <img src="{{ $news->image ?: 'https://placehold.co/800x400/1e293b/4ade80?text=No+Image' }}"
                 class="w-full h-96 object-cover" alt="{{ $news->title }}"
                 onerror="this.onerror=null;this.src='https://placehold.co/800x400/1e293b/4ade80?text=No+Image';">

            <div class="p-8">
                <span class="{{ $badgeColor($news->category) }} text-white text-xs px-3 py-1 rounded-full">
                    {{ $news->category }}
                </span>

                <h1 class="text-4xl font-bold mt-4 text-white leading-snug">{{ $news->title }}</h1>

                <p class="text-sm text-gray-400 mt-2">
                    {{ $news->post_date?->locale('id')->translatedFormat('d F Y') }}
                    @if ($news->user)
                        · Ditulis oleh <span class="text-green-400 font-semibold">{{ $news->user->name }}</span>
                    @endif
                </p>

                @if ($news->document)
                    <div class="mt-4">
                        <a href="{{ $news->document }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 hover:bg-emerald-500/30 px-4 py-2 rounded-xl font-semibold text-sm transition">
                            📄 Unduh Lampiran Dokumen
                        </a>
                    </div>
                @endif

                <div class="mt-6 text-gray-300 leading-relaxed space-y-4">
                    @foreach (array_filter(explode("\n", $news->long_desc), fn ($p) => trim($p) !== '') as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('news.index') }}"
                       class="bg-green-600 hover:bg-green-500 text-white px-8 py-3 rounded-xl font-semibold transition inline-block">
                        ← Kembali ke Daftar Berita
                    </a>
                </div>
            </div>
        </div>

        @if ($relatedNews->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-2xl font-bold mb-6 text-white">Berita Terkait</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($relatedNews as $item)
                        <a href="{{ route('news.show', $item->id) }}"
                           class="bg-black/40 border border-green-600 rounded-xl overflow-hidden hover:-translate-y-1 transition transform backdrop-blur-xl shadow-lg">
                            <img src="{{ $item->image ?: 'https://placehold.co/400x200/1e293b/4ade80?text=No+Image' }}"
                                 class="w-full h-40 object-cover" alt="{{ $item->title }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/400x200/1e293b/4ade80?text=No+Image';">
                            <div class="p-5">
                                <span class="{{ $badgeColor($item->category) }} text-white text-xs px-2 py-1 rounded-full">
                                    {{ $item->category }}
                                </span>
                                <h3 class="font-bold text-lg text-white mt-2">{{ $item->title }}</h3>
                                <p class="text-sm text-gray-400 mt-2 line-clamp-2">{{ $item->long_desc }}</p>
                                <p class="text-xs text-gray-500 mt-3">{{ $item->post_date?->locale('id')->translatedFormat('d F Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endif
@endsection

