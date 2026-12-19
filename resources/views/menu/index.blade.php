@extends('layouts.site', ['title' => 'Katalog F&B — GoStudy'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#718d6c]">TEMAN SAAT BELAJAR</p>
    <div class="mt-3"><h1 class="font-display text-4xl font-extrabold tracking-tight">Katalog F&amp;B</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#768078]">Temukan kopi dan teh, minuman dingin, serta camilan untuk menemani sesi fokusmu.</p></div>
    @forelse($categories as $category => $items)
        <section class="mt-10" aria-label="{{ $category }}">
            <div class="mb-5 flex items-end justify-between"><div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#718d6c]">MENU GOSTUDY</p><h2 class="mt-2 font-display text-2xl font-extrabold">{{ $category }}</h2></div><span class="text-xs font-semibold text-[#768078]">{{ $items->count() }} pilihan</span></div>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($items as $item)
                    <article class="overflow-hidden rounded-3xl border border-[#e8e9e2] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="h-44 rounded-t-3xl bg-[#edf3e8] sm:h-48"><img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-full w-full rounded-t-3xl object-cover" loading="lazy" onerror="this.onerror=null;this.style.display='none';"></div>
                        <div class="p-5">
                        <h3 class="font-display text-lg font-extrabold">{{ $item->name }}</h3>
                        <p class="mt-2 min-h-10 text-sm leading-5 text-[#768078]">{{ $item->description }}</p>
                        <div class="mt-5 flex items-center justify-between border-t border-[#edf0e9] pt-4"><span class="rounded-full bg-[#f2f5ef] px-3 py-1.5 text-xs font-semibold text-[#59675f]">{{ $item->category }}</span><strong class="font-display text-lg">Rp{{ number_format($item->price, 0, ',', '.') }}</strong></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="mt-10 rounded-3xl border border-dashed border-[#cbd5ca] bg-white p-10 text-center"><p class="font-bold">Menu sedang disiapkan.</p><p class="mt-2 text-sm text-[#768078]">Jalankan seeder katalog untuk memuat pilihan F&amp;B.</p></div>
    @endforelse
</section>
@endsection
