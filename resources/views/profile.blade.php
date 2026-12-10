@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl border border-ink/10 shadow-sm overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-wine to-gold"></div>
        <div class="px-6 md:px-10 pb-10">
            <div class="-mt-12 w-24 h-24 rounded-full bg-paper border-4 border-white grid place-items-center text-4xl font-display font-bold text-wine shadow">
                {{ strtoupper(substr($username, 0, 1)) }}
            </div>
            <h1 class="font-display text-3xl font-bold mt-4">{{ $username }}</h1>
            <p class="text-ink/60">Pustakawan · LovRead Library</p>

            <dl class="mt-8 divide-y divide-ink/10">
                @foreach ($detail as $d)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-ink/60">{{ $d['label'] }}</dt>
                        <dd class="font-medium text-right">{{ $d['nilai'] }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="bg-wine text-white rounded-full px-6 py-2.5 font-medium hover:bg-wine/90">Kelola Buku</a>
                <a href="{{ route('logout') }}" class="border border-ink/20 rounded-full px-6 py-2.5 font-medium hover:bg-blush">Keluar</a>
            </div>
        </div>
    </div>
</div>
@endsection
