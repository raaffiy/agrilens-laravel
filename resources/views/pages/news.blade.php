@extends('layouts.app')

@section('title', 'Berita Pertanian - AgriLens')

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
<main class="container mx-auto px-6 py-12">
    <section class="container mx-auto px-6 py-16 text-center">
        <div class="bg-black/40 backdrop-blur-xl p-12 rounded-3xl shadow-2xl">
            <h1 class="text-5xl font-bold text-white">📰 Berita Terbaru <span class="text-green-400">AgriLens</span></h1>
            <p class="mt-4 max-w-2xl mx-auto text-gray-300">
                Update informasi terbaru seputar pertanian, komoditas, teknologi, dan dunia agrikultur.
            </p>
        </div>
    </section>

    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($newsList as $item)
            <div class="bg-black/40 border border-green-500 shadow-lg rounded-2xl overflow-hidden hover:-translate-y-2 transition transform duration-300 backdrop-blur-xl">
                <img src="{{ $item->image ?: 'https://placehold.co/400x400/1e293b/4ade80?text=No+Image' }}"
                     class="w-full h-48 object-cover" alt="{{ $item->title }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/400x400/1e293b/4ade80?text=No+Image';">
                <div class="p-6">
                    <span class="{{ $badgeColor($item->category) }} text-white text-xs px-3 py-1 rounded-full">
                        {{ $item->category }}
                    </span>

                    <h3 class="text-xl font-bold mt-3 text-white">{{ $item->title }}</h3>

                    <p class="text-gray-300 text-sm mt-2">
                        {{ \Illuminate\Support\Str::limit($item->long_desc, 100) }}
                    </p>

                    <p class="text-xs text-gray-500 mt-3">
                        {{ $item->post_date?->locale('id')->translatedFormat('d F Y') }}
                    </p>

                    <a href="{{ route('news.show', $item->id) }}" class="block mt-4 text-green-400 font-semibold hover:underline hover:text-green-300">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-400 col-span-full">Belum ada berita.</p>
        @endforelse
    </div>
</main>
@endsection

