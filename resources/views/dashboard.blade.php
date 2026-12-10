@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <section class="rounded-3xl bg-gradient-to-br from-wine to-[#0B2A6B] text-white p-8 md:p-12 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-56 h-56 rounded-full bg-gold/20"></div>
        <p class="text-white/70 text-sm mb-1">Dashboard Pustakawan</p>
        <h1 class="font-display text-3xl md:text-5xl font-bold">Halo, {{ $username }}! 📖</h1>
        <p class="mt-3 text-white/80 max-w-xl">Pantau koleksi perpustakaan dan kelola data buku dengan cepat.</p>
        <a href="{{ route('pengelolaan', ['username' => $username]) }}"
           class="inline-block mt-6 bg-gold text-ink font-bold rounded-full px-6 py-3 hover:brightness-110 transition">Kelola Buku →</a>
    </section>

    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
        @foreach ($stats as $s)
            <div class="bg-white rounded-2xl p-5 border border-ink/10 shadow-sm">
                <div class="text-2xl">{{ $s['ikon'] }}</div>
                <p class="text-3xl font-display font-bold text-wine mt-2">{{ $s['nilai'] }}</p>
                <p class="text-sm text-ink/60">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-10">
        <div class="flex items-end justify-between mb-4">
            <h2 class="font-display text-2xl font-bold">Buku Terbaru</h2>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="text-wine text-sm font-medium hover:underline">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach ($terbaru as $b)
                <article class="group">
                    <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-md bg-blush group-hover:-translate-y-1 transition">
                        @if ($b['gambar_url'])
                            <img src="{{ $b['gambar_url'] }}" alt="{{ $b['judul'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full grid place-items-center text-5xl font-display text-wine">{{ strtoupper(substr($b['judul'], 0, 1)) }}</div>
                        @endif
                    </div>
                    <h3 class="font-bold mt-3 leading-tight">{{ $b['judul'] }}</h3>
                    <p class="text-sm text-ink/60">{{ $b['penulis'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
