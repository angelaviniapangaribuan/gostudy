<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'GoStudy' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}h1,h2,h3{font-family:'Manrope',sans-serif}</style>
</head>
<body class="min-h-screen bg-[#f8f8f5] text-[#1c2e28] antialiased">
    <header class="sticky top-0 z-40 border-b border-[#e7e9e1] bg-[#f8f8f5]/95 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-extrabold"><span class="grid size-10 place-items-center rounded-xl bg-[#285c48] text-lg text-white">G</span><span class="font-display text-xl">Go<span class="text-[#52836a]">Study</span></span></a>
            <div class="hidden items-center gap-5 lg:flex"><a href="{{ route('home') }}" class="text-sm font-semibold text-[#59675f] hover:text-[#285c48]">Beranda</a><a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-[#285c48]">Katalog Ruangan</a><a href="{{ route('home') }}#lokasi" class="text-sm font-semibold text-[#59675f] hover:text-[#285c48]">Lokasi Cabang</a><a href="{{ route('home') }}#student-pass" class="text-sm font-semibold text-[#59675f] hover:text-[#285c48]">Student Pass</a><a href="{{ route('home') }}#konsumsi" class="text-sm font-semibold text-[#59675f] hover:text-[#285c48]">Katalog F&amp;B</a><a href="{{ route('home') }}#faq" class="text-sm font-semibold text-[#59675f] hover:text-[#285c48]">FAQ</a></div>
            <div class="flex shrink-0 items-center gap-2">@auth<a href="{{ route('dashboard') }}" class="hidden rounded-full border border-[#dce3db] px-4 py-2 text-sm font-bold text-[#285c48] sm:inline-flex">{{ auth()->user()->name }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-full bg-[#285c48] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#1f4938]">Keluar</button></form>@else<a href="{{ route('login') }}" class="rounded-full border border-[#dce3db] px-4 py-2 text-sm font-bold text-[#285c48]">Masuk</a>@endauth</div>
        </nav>
        <div class="flex gap-5 overflow-x-auto border-t border-[#e7e9e1] px-5 py-3 lg:hidden"><a href="{{ route('rooms.index') }}" class="whitespace-nowrap text-xs font-semibold">Katalog Ruangan</a><a href="{{ route('home') }}#lokasi" class="whitespace-nowrap text-xs">Lokasi Cabang</a><a href="{{ route('home') }}#student-pass" class="whitespace-nowrap text-xs">Student Pass</a><a href="{{ route('home') }}#konsumsi" class="whitespace-nowrap text-xs">Katalog F&amp;B</a><a href="{{ route('home') }}#faq" class="whitespace-nowrap text-xs">FAQ</a></div>
    </header>
    <main>@yield('content')</main>
    <footer class="border-t border-[#e7e9e1] bg-white"><div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-7 text-xs text-[#768078] sm:flex-row sm:items-center sm:justify-between lg:px-8"><a href="{{ route('home') }}" class="font-display text-lg font-extrabold text-[#1c2e28]">Go<span class="text-[#52836a]">Study</span></a><p>Ruang nyaman. Fokus maksimal. Bertumbuh bersama.</p><p>© {{ date('Y') }} GoStudy</p></div></footer>
</body>
</html>
