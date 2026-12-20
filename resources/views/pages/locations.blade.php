@extends('layouts.site', ['title' => 'Lokasi Cabang — GoStudy'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">DEKAT DENGAN KAMPUS</p><h1 class="mt-3 font-display text-4xl font-extrabold tracking-tight">Lokasi GoStudy.</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pilih cabang dan temukan ruang nyaman di sekitar kampusmu.</p>
    <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($branches as $branch)
            <article class="flex flex-col justify-between rounded-3xl border border-[#d3d9c6] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"><div><span class="grid size-12 place-items-center rounded-2xl bg-[#E6E9D8]"><svg viewBox="0 0 24 24" fill="none" class="size-6 text-[#03695E]" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg></span><h2 class="mt-5 font-display text-xl font-extrabold">{{ $branch->name }}</h2><p class="mt-2 text-sm leading-6 text-[#53605c]">{{ $branch->address }}</p><p class="mt-3 text-xs font-semibold text-[#6EAF5F]">{{ $branch->rooms_count }} pilihan ruangan</p></div><div class="mt-6 flex items-center justify-between gap-3 border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">{{ $branch->city }}</span><a href="{{ route('rooms.index', ['branch_id' => $branch->id]) }}" class="text-sm font-extrabold text-[#03695E]">Lihat ruangan &rarr;</a></div></article>
        @empty
            <p class="rounded-2xl bg-white p-6 text-sm text-[#53605c]">Cabang sedang disiapkan. Jalankan seeder katalog untuk menampilkan lokasi.</p>
        @endforelse
    </div>
</section>
@endsection
