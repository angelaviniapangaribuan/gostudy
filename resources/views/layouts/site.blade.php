<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#E6E9D8">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-gostudy.jpg') }}">
    <title>{{ $title ?? 'GoStudy' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}h1,h2,h3,.font-display{font-family:'Manrope',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#E6E9D8] text-[#17211F] antialiased">
    @php
        $navigation = [
            ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Katalog Ruangan', 'url' => route('rooms.index'), 'active' => request()->routeIs('rooms.*', 'bookings.*')],
            ['label' => 'Lokasi Cabang', 'url' => route('locations.index'), 'active' => request()->routeIs('locations.*', 'branches.*')],
            ['label' => 'Student Pass', 'url' => route('student-pass'), 'active' => request()->routeIs('student-pass')],
            ['label' => 'Katalog F&B', 'url' => route('menu.index'), 'active' => request()->routeIs('menu.*')],
            ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
            ['label' => 'Tentang Kami', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ];
    @endphp
    <header class="sticky top-0 z-40 border-b border-[#d3d9c6] bg-[#E6E9D8]/95 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-extrabold" aria-label="GoStudy beranda"><img src="{{ asset('images/logo-gostudy.jpg') }}" alt="Logo GoStudy" class="size-10 rounded-lg object-cover"><span class="font-display text-xl">Go<span class="text-[#6EAF5F]">Study</span></span></a>
            <div class="hidden items-center gap-4 xl:flex">
                @foreach($navigation as $item)
                    <a href="{{ $item['url'] }}" @class(['border-b-2 pb-1 text-sm transition', 'border-[#6EAF5F] font-extrabold text-[#03695E]' => $item['active'], 'border-transparent font-semibold text-[#46534F] hover:border-[#239ECA] hover:text-[#03695E]' => ! $item['active']]) @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </div>
            <div class="flex shrink-0 items-center gap-2">
                @auth
                    <a href="{{ route('profile.index') }}" @class(['max-w-36 truncate rounded-full border px-3 py-2 text-xs sm:max-w-56 sm:px-4 sm:text-sm', 'border-[#6EAF5F] bg-[#E6E9D8] font-extrabold text-[#03695E]' => request()->routeIs('profile.*'), 'border-[#cbd3c2] font-bold text-[#03695E]' => ! request()->routeIs('profile.*')])>{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-full bg-[#03695E] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#02574f]">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-[#cbd3c2] px-4 py-2 text-sm font-bold text-[#03695E]">Masuk</a>
                @endauth
            </div>
        </nav>
        <div class="flex gap-5 overflow-x-auto border-t border-[#d3d9c6] px-5 py-3 xl:hidden" aria-label="Navigasi mobile">
            @foreach($navigation as $item)
                <a href="{{ $item['url'] }}" @class(['whitespace-nowrap border-b-2 pb-1 text-xs', 'border-[#6EAF5F] font-extrabold text-[#03695E]' => $item['active'], 'border-transparent font-medium text-[#46534F]' => ! $item['active']]) @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="border-t border-[#d3d9c6] bg-white"><div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-7 text-xs text-[#46534F] sm:flex-row sm:items-center sm:justify-between lg:px-8"><a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-display text-lg font-extrabold text-[#17211F]"><img src="{{ asset('images/logo-gostudy.jpg') }}" alt="Logo GoStudy" class="size-9 rounded-lg object-cover">Go<span class="-ml-2 text-[#6EAF5F]">Study</span></a><div class="flex flex-wrap gap-x-5 gap-y-2"><a href="{{ route('about') }}" class="hover:text-[#03695E]">Tentang Kami</a><a href="{{ route('faq') }}" class="hover:text-[#03695E]">FAQ</a><a href="{{ route('locations.index') }}" class="hover:text-[#03695E]">Lokasi Cabang</a></div><p>&copy; {{ date('Y') }} GoStudy</p></div></footer>
</body>
</html>
