<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#E6E9D8">
    <title>GoStudy — Ruang fokus, ide tumbuh</title>
    <meta name="description" content="Temukan ruang belajar nyaman di GoStudy. Booking ruang individu dan kelompok di UNJ Rawamangun atau UI Depok.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'DM Sans',sans-serif} h1,h2,h3,.font-display{font-family:'Manrope',sans-serif}
        .hero-image{background-image:linear-gradient(90deg,rgba(21,42,34,.86),rgba(21,42,34,.25)),url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=2000&q=85')}
        .room-pod{background-image:linear-gradient(0deg,rgba(20,32,28,.63),transparent 70%),url('https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=900&q=80')}
        .room-study{background-image:linear-gradient(0deg,rgba(20,32,28,.63),transparent 70%),url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80')}
        .room-group{background-image:linear-gradient(0deg,rgba(20,32,28,.63),transparent 70%),url('https://images.unsplash.com/photo-1517502884422-41ea4866d71c?auto=format&fit=crop&w=900&q=80')}
        html{scroll-behavior:smooth;scroll-padding-top:90px}
    </style>
</head>
<body class="bg-[#E6E9D8] text-[#17211F] antialiased">
    <header class="sticky top-0 z-50 border-b border-[#d3d9c6] bg-[#E6E9D8]/95 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2.5" aria-label="GoStudy beranda">
                <span class="grid size-10 place-items-center rounded-xl bg-[#03695E] text-white"><svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true"><path d="M5 19V8.5L12 4l7 4.5V19h-5v-6h-4v6H5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 8 3 2 3-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="font-display text-xl font-extrabold tracking-tight">Go<span class="text-[#6EAF5F]">Study</span></span>
            </a>
            <div class="hidden items-center gap-6 xl:flex">
                <a href="{{ url('/') }}" class="text-sm font-semibold text-[#03695E]">Beranda</a>
                <a href="{{ route('rooms.index') }}" class="text-sm font-medium text-[#53605c] transition hover:text-[#03695E]">Katalog Ruangan</a>
                <a href="#lokasi" class="text-sm font-medium text-[#53605c] transition hover:text-[#03695E]">Lokasi Cabang</a>
                <a href="#student-pass" class="text-sm font-medium text-[#53605c] transition hover:text-[#03695E]">Student Pass</a>
                <a href="{{ route('menu.index') }}" class="text-sm font-medium text-[#53605c] transition hover:text-[#03695E]">Katalog F&amp;B</a>
                <a href="#faq" class="text-sm font-medium text-[#53605c] transition hover:text-[#03695E]">FAQ</a>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden rounded-full border border-[#cbd3c2] px-4 py-2 text-sm font-semibold text-[#03695E] sm:inline-flex">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="rounded-full bg-[#03695E] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#02574f]">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="hidden px-3 py-2 text-sm font-semibold text-[#03695E] sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#03695E] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#02574f]">Mulai booking</a>
                @endauth
            </div>
        </nav>
        <div class="flex gap-5 overflow-x-auto border-t border-[#d3d9c6] px-5 py-3 xl:hidden">
            <a href="{{ url('/') }}" class="whitespace-nowrap text-xs font-semibold text-[#03695E]">Beranda</a><a href="{{ route('rooms.index') }}" class="whitespace-nowrap text-xs text-[#53605c]">Katalog Ruangan</a><a href="#lokasi" class="whitespace-nowrap text-xs text-[#53605c]">Lokasi Cabang</a><a href="#student-pass" class="whitespace-nowrap text-xs text-[#53605c]">Student Pass</a><a href="{{ route('menu.index') }}" class="whitespace-nowrap text-xs text-[#53605c]">Katalog F&amp;B</a><a href="#faq" class="whitespace-nowrap text-xs text-[#53605c]">FAQ</a>
        </div>
    </header>

    <main>
        <section class="mx-auto max-w-7xl px-5 pt-6 lg:px-8 lg:pt-8">
            <div class="hero-image relative isolate overflow-hidden rounded-[2rem] bg-cover bg-center px-7 py-16 text-white sm:px-12 sm:py-20 lg:px-20 lg:py-28">
                <div class="max-w-2xl">
                    <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold tracking-wide backdrop-blur"><span class="size-2 rounded-full bg-[#6EAF5F]"></span> RUANG NYAMAN, FOKUS MAKSIMAL</span>
                    <h1 class="font-display text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-7xl">Temukan ruang<br class="hidden sm:block"> untuk <span class="text-[#6EAF5F]">ide besarmu.</span></h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-white/80 sm:text-lg">Belajar sendiri, berkolaborasi, atau mengejar deadline. Ada ruang yang pas untuk setiap cara kamu bertumbuh.</p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#6EAF5F] px-6 py-3.5 text-sm font-extrabold text-[#17211F] transition hover:bg-white">Jelajahi ruangan <span aria-hidden="true">↗</span></a>
                        <a href="#lokasi" class="inline-flex items-center rounded-full border border-white/40 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Lihat lokasi</a>
                    </div>
                    <div class="mt-12 flex flex-wrap gap-x-8 gap-y-3 text-sm text-white/80"><span>✦ Wi-Fi cepat</span><span>✦ Ruang kedap suara</span><span>✦ Fasilitas lengkap</span></div>
                </div>
                <div class="absolute bottom-8 right-8 hidden rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md lg:block"><p class="text-xs text-white/70">Tempat fokus dimulai</p><p class="mt-1 font-display text-lg font-bold">di dekat kampusmu.</p></div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl grid-cols-2 gap-3 px-5 py-7 sm:grid-cols-4 lg:px-8 lg:py-9" aria-label="Keunggulan GoStudy">
            <div class="rounded-2xl border border-[#d3d9c6] bg-white p-4 sm:p-5"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><p class="mt-3 font-display text-sm font-bold">Booking fleksibel</p><p class="mt-1 text-xs leading-5 text-[#53605c]">Atur waktu sesuai ritmemu</p></div>
            <div class="rounded-2xl border border-[#d3d9c6] bg-white p-4 sm:p-5"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><p class="mt-3 font-display text-sm font-bold">Fokus tanpa distraksi</p><p class="mt-1 text-xs leading-5 text-[#53605c]">Ruang dirancang untuk belajar</p></div>
            <div class="rounded-2xl border border-[#d3d9c6] bg-white p-4 sm:p-5"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.2a3 3 0 0 1 0 5.6M18 14a5 5 0 0 1 3 4.6V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><p class="mt-3 font-display text-sm font-bold">Belajar bareng</p><p class="mt-1 text-xs leading-5 text-[#53605c]">Ruang untuk ide dan diskusi</p></div>
            <div class="rounded-2xl border border-[#d3d9c6] bg-white p-4 sm:p-5"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M2 10h20M6 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><p class="mt-3 font-display text-sm font-bold">Bayar praktis</p><p class="mt-1 text-xs leading-5 text-[#53605c]">Pembayaran digital mudah</p></div>
        </section>

        <section id="ruangan" class="mx-auto max-w-7xl px-5 py-14 lg:px-8 lg:py-20">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">PILIH SESUAI KEBUTUHAN</p><h2 class="mt-3 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Ruang yang bikin betah.</h2><p class="mt-3 max-w-xl text-sm leading-6 text-[#53605c]">Dari sesi fokus singkat sampai diskusi kelompok, temukan tempat yang pas untuk produktif.</p></div><a href="#lokasi" class="text-sm font-bold text-[#03695E]">Lihat semua ruang <span aria-hidden="true">→</span></a></div>
            <div class="grid gap-5 md:grid-cols-3">
                @forelse($rooms as $room)
                    <article class="overflow-hidden rounded-3xl border border-[#d3d9c6] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <a href="{{ route('rooms.show', $room->slug) }}" class="block h-52 bg-cover bg-center" style="background-image:linear-gradient(0deg,rgba(20,32,28,.63),transparent 70%),url('{{ $room->image_url }}')"><span class="ml-4 mt-4 inline-flex rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold text-[#03695E]">{{ $room->branch->name }}</span><span class="mt-24 block px-5 font-display text-xl font-extrabold text-white">{{ $room->name }}</span></a>
                        <div class="p-5"><p class="text-sm text-[#53605c]">{{ $room->description }}</p><div class="mt-4 flex flex-wrap gap-2"><span class="rounded-full bg-[#E6E9D8] px-3 py-1.5 text-[11px] font-semibold text-[#53605c]">Maks. {{ $room->capacity }} orang</span>@foreach(array_slice($room->facilities ?? [], 0, 2) as $feature)<span class="rounded-full bg-[#E6E9D8] px-3 py-1.5 text-[11px] font-semibold text-[#53605c]">{{ $feature }}</span>@endforeach</div>
                            <div class="mt-6 flex items-end justify-between border-t border-[#d3d9c6] pt-4"><p><span class="font-display text-xl font-extrabold">Rp{{ number_format($room->price_per_hour, 0, ',', '.') }}</span><span class="text-xs text-[#53605c]"> /jam</span></p><a href="{{ route('bookings.create', ['branch_id' => $room->branch_id, 'room_id' => $room->id]) }}" class="rounded-full bg-[#03695E] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#02574f]">Booking <span aria-hidden="true">↗</span></a></div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-2xl bg-white p-6 text-sm text-[#53605c]">Katalog ruangan sedang disiapkan. Jalankan seeder GoStudy untuk menampilkan pilihan ruang.</p>
                @endforelse
            </div>
        </section>

        <section id="student-pass" class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
            <div class="grid overflow-hidden rounded-[2rem] bg-[#E6E9D8] md:grid-cols-[1.1fr_.9fr]">
                <div class="p-8 sm:p-12 lg:p-16"><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">BELAJAR LEBIH SERING, LEBIH HEMAT</p><h2 class="mt-4 max-w-lg font-display text-3xl font-extrabold leading-tight sm:text-4xl">Jadikan fokus bagian dari rutinitasmu.</h2><p class="mt-4 max-w-lg text-sm leading-6 text-[#53605c]">Dengan Student Pass bulanan, nikmati akses belajar yang lebih praktis dan benefit spesial untuk mahasiswa.</p><ul class="mt-6 space-y-3 text-sm font-medium text-[#33413D]"><li>✓ Harga spesial untuk sesi belajar rutin</li><li>✓ Pilih cabang dan ruang favoritmu</li><li>✓ Pembayaran mudah dan aman</li></ul><a href="{{ route('register') }}" class="mt-8 inline-flex rounded-full bg-[#03695E] px-6 py-3 text-sm font-bold text-white hover:bg-[#02574f]">Kenali Student Pass <span class="ml-2">→</span></a></div>
                <div class="relative min-h-64 bg-cover bg-center" style="background-image:linear-gradient(0deg,rgba(35,66,50,.1),rgba(35,66,50,.1)),url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1100&q=80')"><div class="absolute bottom-6 left-6 rounded-2xl bg-white/90 p-4 backdrop-blur"><p class="text-xs text-[#53605c]">Satu pass, banyak peluang</p><p class="mt-1 font-display font-extrabold text-[#03695E]">#BelajarMakinFokus</p></div></div>
            </div>
        </section>

        <section id="lokasi" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
            <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">DEKAT DENGAN KAMPUS</p><h2 class="mt-3 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Pilih cabang favoritmu.</h2><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pilih lokasi belajar terdekat dari kampusmu.</p></div>
                <label for="location-branch-filter" class="block w-full lg:max-w-sm"><span class="mb-2 block text-sm font-bold text-[#33413D]">Pilih Lokasi Cabang</span><span class="relative block"><select id="location-branch-filter" class="w-full appearance-none rounded-2xl border border-[#cbd3c2] bg-white px-4 py-3.5 pr-12 text-sm font-semibold text-[#03695E] shadow-sm outline-none transition focus:border-[#6EAF5F] focus:ring-2 focus:ring-[#03695E]/15"><option value="all">Semua Cabang</option>@foreach($branches as $branch)<option value="{{ $branch->slug }}">{{ $branch->name }}</option>@endforeach</select><svg viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute right-4 top-1/2 size-5 -translate-y-1/2 text-[#03695E]" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></label>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($branches as $branch)
                    <article data-branch-card data-branch-slug="{{ $branch->slug }}" class="flex flex-col justify-between rounded-3xl border border-[#d3d9c6] bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg sm:p-7">
                        <div><span class="grid size-12 place-items-center rounded-2xl bg-[#E6E9D8]"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg></span><h3 class="mt-5 font-display text-xl font-extrabold">{{ $branch->name }}</h3><p class="mt-2 text-sm leading-6 text-[#53605c]">{{ $branch->address }}</p><p class="mt-3 text-xs font-semibold text-[#6EAF5F]">{{ $branch->rooms_count }} pilihan ruangan</p></div>
                        <div class="mt-6 flex items-center justify-between gap-3 border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">{{ $branch->city }}</span><a href="{{ route('rooms.index', ['branch_id' => $branch->id]) }}" class="text-sm font-bold text-[#03695E]">Lihat ruangan &rarr;</a></div>
                    </article>
                @endforeach
            </div>
        </section>
        <script>
            (() => {
                const filter = document.getElementById('location-branch-filter');
                if (!filter) return;
                filter.addEventListener('change', () => {
                    document.querySelectorAll('[data-branch-card]').forEach(card => {
                        card.style.display = filter.value === 'all' || card.dataset.branchSlug === filter.value ? '' : 'none';
                    });
                });
            })();
        </script>

        <section id="konsumsi" class="bg-[#E6E9D8]">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-14 md:grid-cols-[1fr_auto] md:items-center lg:px-8 lg:py-16"><div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">TEMAN SAAT BELAJAR</p><h2 class="mt-3 font-display text-3xl font-extrabold">Isi energi, lanjut berproses.</h2><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pilih kopi, minuman segar, dan camilan dari katalog F&amp;B dan vending machine di cabang kami.</p><div class="mt-5 flex flex-wrap gap-2"><span class="rounded-full bg-white px-4 py-2 text-xs font-semibold">☕ Kopi &amp; teh</span><span class="rounded-full bg-white px-4 py-2 text-xs font-semibold">🥤 Minuman dingin</span><span class="rounded-full bg-white px-4 py-2 text-xs font-semibold">🥐 Camilan</span></div></div><a href="{{ route('menu.index') }}" class="inline-flex w-fit items-center rounded-full border border-[#cbd3c2] px-6 py-3 text-sm font-bold text-[#03695E] hover:bg-white">Jelajahi katalog <span class="ml-2">→</span></a></div>
        </section>

        <section id="faq" class="mx-auto max-w-4xl px-5 py-16 lg:py-20">
            <div class="text-center"><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">ADA YANG INGIN DITANYAKAN?</p><h2 class="mt-3 font-display text-3xl font-extrabold">Pertanyaan umum.</h2></div>
            <div class="mt-8 divide-y divide-[#d3d9c6] border-y border-[#d3d9c6]">
                <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold">Bagaimana cara booking ruangan?<span class="text-xl text-[#6EAF5F] transition group-open:rotate-45">+</span></summary><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pilih tipe ruang dan cabang yang kamu inginkan, lalu lanjutkan reservasi secara online.</p></details>
                <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold">Pembayaran apa saja yang tersedia?<span class="text-xl text-[#6EAF5F] transition group-open:rotate-45">+</span></summary><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pembayaran online dirancang praktis melalui E-Wallet dan QRIS.</p></details>
                <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold">Apakah saya bisa datang sendiri atau berkelompok?<span class="text-xl text-[#6EAF5F] transition group-open:rotate-45">+</span></summary><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Tentu. Pilih Focus Pod atau Study Room untuk sesi mandiri, dan Group Meeting Room untuk belajar bersama.</p></details>
            </div>
        </section>

        <section id="booking" class="mx-auto max-w-7xl px-5 pb-16 lg:px-8"><div class="flex flex-col items-start justify-between gap-6 rounded-[2rem] bg-[#03695E] p-8 text-white sm:p-12 md:flex-row md:items-center"><div><p class="text-xs font-bold uppercase tracking-[.2em] text-[#b9e2aa]">WAKTUNYA PUNYA RUANG SENDIRI</p><h2 class="mt-3 font-display text-3xl font-extrabold">Sesi fokusmu dimulai di sini.</h2><p class="mt-2 text-sm text-white/75">Temukan ruang yang tepat untuk langkahmu berikutnya.</p></div><a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="shrink-0 rounded-full bg-[#6EAF5F] px-6 py-3.5 text-sm font-extrabold text-[#17211F] hover:bg-white">{{ auth()->check() ? 'Pilih ruangan' : 'Buat akun gratis' }} <span class="ml-2">↗</span></a></div></section>
    </main>

    <footer class="border-t border-[#d3d9c6] bg-white"><div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-7 text-sm sm:flex-row sm:items-center sm:justify-between lg:px-8"><a href="{{ url('/') }}" class="font-display text-lg font-extrabold">Go<span class="text-[#6EAF5F]">Study</span></a><p class="text-xs text-[#53605c]">Ruang nyaman. Fokus maksimal. Bertumbuh bersama.</p><p class="text-xs text-[#53605c]">© {{ date('Y') }} GoStudy</p></div></footer>
</body>
</html>
