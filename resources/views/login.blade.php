@extends('layouts.app')

@section('title', 'Masuk')
@section('tanpa-nav', 'ya')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">

    <div class="hidden lg:flex bg-wine text-white items-center justify-center p-12 relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full bg-gold/10"></div>
        <div class="relative text-center">
            <div class="flex justify-center items-end gap-4 mb-10">
                @foreach ($covers as $i => $c)
                    <img src="{{ $c['gambar_url'] }}" alt="{{ $c['judul'] }}"
                         class="w-36 rounded-lg shadow-2xl {{ $i === 1 ? '-translate-y-6' : '' }} {{ $i === 0 ? '-rotate-6' : ($i === 2 ? 'rotate-6' : '') }}">
                @endforeach
            </div>
            <h1 class="font-display text-5xl font-bold mb-3">LovRead</h1>
            <p class="text-white/80 max-w-sm mx-auto">Kelola koleksi buku perpustakaan dengan rapi, dari satu tempat.</p>
        </div>
    </div>

    <div class="flex items-center justify-center p-6">
        <form action="{{ route('login.proses') }}" method="POST" class="w-full max-w-sm">
            @csrf
            <p class="font-display text-3xl font-bold text-wine mb-1"><span class="text-gold">♥</span> LovRead</p>
            <h2 class="text-2xl font-bold mt-6">Selamat datang 👋</h2>
            <p class="text-ink/60 mb-6 text-sm">Masuk sebagai pustakawan untuk mengelola buku.</p>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <label class="block text-sm font-medium mb-1" for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="mis. fauzan"
                   class="w-full rounded-xl border border-ink/15 bg-white px-4 py-3 mb-4 focus:outline-none focus:ring-2 focus:ring-wine/40">

            <label class="block text-sm font-medium mb-1" for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Minimal 4 karakter"
                   class="w-full rounded-xl border border-ink/15 bg-white px-4 py-3 mb-6 focus:outline-none focus:ring-2 focus:ring-wine/40">

            <button type="submit" class="w-full bg-wine text-white font-bold rounded-xl py-3 hover:bg-wine/90 transition">Masuk</button>
            <p class="text-xs text-ink/50 text-center mt-4">Login — username & password bebas diisi.</p>
        </form>
    </div>
</div>
@endsection
