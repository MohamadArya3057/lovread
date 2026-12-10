<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LovRead') · LovRead Library</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { paper: '#F2F7FD', ink: '#0F1B2D', wine: '#1D4ED8', blush: '#DBEAFE', gold: '#38BDF8' },
                    fontFamily: { display: ['Fraunces', 'serif'], sans: ['"DM Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-paper text-ink font-sans min-h-screen flex flex-col">

    @if (empty(trim($__env->yieldContent('tanpa-nav'))))
        <x-navbar :username="$username ?? 'Pustakawan'" />
    @endif

    @include('partials.alert')

    <main class="flex-1">
        @yield('content')
    </main>

    @if (empty(trim($__env->yieldContent('tanpa-nav'))))
        <x-footer />
    @endif

    @stack('scripts')
</body>
</html>
