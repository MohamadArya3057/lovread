@props(['username' => 'Pustakawan'])

@php
    $menu = [
        ['label' => 'Dashboard',   'route' => 'dashboard'],
        ['label' => 'Pengelolaan', 'route' => 'pengelolaan'],
        ['label' => 'Profil',      'route' => 'profile'],
    ];
@endphp

<header class="bg-wine text-white sticky top-0 z-30 shadow-md" x-data="{ buka: false }">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('dashboard', ['username' => $username]) }}" class="font-display text-2xl font-bold flex items-center gap-2">
            <span class="text-gold">♥</span> LovRead
        </a>

        <nav class="hidden md:flex items-center gap-1">
            @foreach ($menu as $m)
                <a href="{{ route($m['route'], ['username' => $username]) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->routeIs($m['route']) ? 'bg-white text-wine' : 'hover:bg-white/15' }}">
                    {{ $m['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden md:flex items-center gap-3">
            <span class="w-9 h-9 rounded-full bg-gold text-ink font-bold grid place-items-center">{{ strtoupper(substr($username, 0, 1)) }}</span>
            <span class="text-sm">{{ $username }}</span>
            <a href="{{ route('logout') }}" class="text-sm border border-white/40 rounded-full px-4 py-1.5 hover:bg-white hover:text-wine transition">Keluar</a>
        </div>

        <button class="md:hidden text-2xl" @click="buka = !buka" aria-label="Menu">☰</button>
    </div>

    <div class="md:hidden border-t border-white/20 px-4 py-3 space-y-1" x-show="buka" x-cloak>
        @foreach ($menu as $m)
            <a href="{{ route($m['route'], ['username' => $username]) }}"
               class="block px-3 py-2 rounded-lg {{ request()->routeIs($m['route']) ? 'bg-white text-wine' : 'hover:bg-white/15' }}">
                {{ $m['label'] }}
            </a>
        @endforeach
        <a href="{{ route('logout') }}" class="block px-3 py-2 rounded-lg hover:bg-white/15">Keluar ({{ $username }})</a>
    </div>
</header>
