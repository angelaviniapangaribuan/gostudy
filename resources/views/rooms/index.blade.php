@extends('layouts.site', ['title' => 'Katalog Ruangan — GoStudy'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">RUANG UNTUK SETIAP RENCANA</p>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-5"><div><h1 class="font-display text-4xl font-extrabold tracking-tight">Katalog ruangan</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Bandingkan kapasitas, fasilitas, dan harga. Pilih ruang yang paling mendukung fokusmu.</p></div>
        <form method="GET" action="{{ route('rooms.index') }}" class="flex items-center gap-2"><label for="branch_id" class="sr-only">Filter cabang</label><select id="branch_id" name="branch_id" class="rounded-full border border-[#cbd3c2] bg-white px-4 py-2.5 text-sm" onchange="this.form.submit()"><option value="" @selected($selectedBranch === 0)>Semua cabang</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected($selectedBranch === $branch->id)>{{ $branch->name }}</option>@endforeach</select></form>
    </div>
    @if($rooms->isEmpty())<div class="mt-10 rounded-3xl border border-dashed border-[#cbd5ca] bg-white p-10 text-center"><p class="font-bold">Belum ada ruangan untuk filter ini.</p><p class="mt-2 text-sm text-[#53605c]">Jalankan seeder katalog untuk memuat pilihan ruang GoStudy.</p></div>@else
        <div class="mt-9 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($rooms as $room)
            <article class="overflow-hidden rounded-3xl border border-[#d3d9c6] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <a href="{{ route('rooms.show', $room->slug) }}" class="group relative block h-52 overflow-hidden bg-[#E6E9D8]"><img src="{{ $room->image_url }}" alt="{{ $room->name }} di {{ $room->branch->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy"><span class="absolute inset-0 bg-gradient-to-t from-[#17211F]/75 via-transparent to-transparent"></span><span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-[#03695E]">{{ $room->branch->name }}</span><span class="absolute bottom-4 left-5 font-display text-xl font-extrabold text-white">{{ $room->name }}</span></a>
                <div class="p-5"><p class="min-h-10 text-sm leading-5 text-[#53605c]">{{ $room->description }}</p><div class="mt-3 flex items-center justify-between text-xs text-[#53605c]"><span>♙ Maks. {{ $room->capacity }} orang</span><span class="font-semibold">{{ implode(' · ', array_slice($room->facilities ?? [], 0, 2)) }}</span></div><div class="mt-5 flex items-end justify-between border-t border-[#d3d9c6] pt-4"><p><strong class="font-display text-xl">Rp{{ number_format($room->price_per_hour, 0, ',', '.') }}</strong><span class="text-xs text-[#53605c]"> / jam</span></p><a href="{{ route('rooms.show', $room->slug) }}" class="rounded-full bg-[#03695E] px-4 py-2.5 text-xs font-bold text-white">Detail &amp; Booking →</a></div></div>
            </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
