@extends('layouts.site', ['title' => 'Katalog Ruangan — GoStudy'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#718d6c]">RUANG UNTUK SETIAP RENCANA</p>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-5"><div><h1 class="font-display text-4xl font-extrabold tracking-tight">Katalog ruangan</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#768078]">Bandingkan kapasitas, fasilitas, dan harga. Pilih ruang yang paling mendukung fokusmu.</p></div>
        <form method="GET" action="{{ route('rooms.index') }}" class="flex items-center gap-2"><label for="branch_id" class="sr-only">Filter cabang</label><select id="branch_id" name="branch_id" class="rounded-full border border-[#dce3db] bg-white px-4 py-2.5 text-sm" onchange="this.form.submit()"><option value="" @selected($selectedBranch === 0)>Semua cabang</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected($selectedBranch === $branch->id)>{{ $branch->name }}</option>@endforeach</select></form>
    </div>
    @if($rooms->isEmpty())<div class="mt-10 rounded-3xl border border-dashed border-[#cbd5ca] bg-white p-10 text-center"><p class="font-bold">Belum ada ruangan untuk filter ini.</p><p class="mt-2 text-sm text-[#768078]">Jalankan seeder katalog untuk memuat pilihan ruang GoStudy.</p></div>@else
        <div class="mt-9 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($rooms as $room)
            <article class="overflow-hidden rounded-3xl border border-[#e8e9e2] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <a href="{{ route('rooms.show', $room->slug) }}" class="block h-52 bg-cover bg-center" style="background-image:linear-gradient(0deg,rgba(20,32,28,.55),transparent 70%),url('{{ $room->image_url }}')"><span class="ml-5 mt-4 inline-flex rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold text-[#285c48]">{{ $room->branch->name }}</span><span class="mt-24 block px-5 font-display text-xl font-extrabold text-white">{{ $room->name }}</span></a>
                <div class="p-5"><p class="min-h-10 text-sm leading-5 text-[#768078]">{{ $room->description }}</p><div class="mt-3 flex items-center justify-between text-xs text-[#59675f]"><span>♙ Maks. {{ $room->capacity }} orang</span><span class="font-semibold">{{ implode(' · ', array_slice($room->facilities ?? [], 0, 2)) }}</span></div><div class="mt-5 flex items-end justify-between border-t border-[#edf0e9] pt-4"><p><strong class="font-display text-xl">Rp{{ number_format($room->price_per_hour, 0, ',', '.') }}</strong><span class="text-xs text-[#768078]"> / jam</span></p><a href="{{ route('rooms.show', $room->slug) }}" class="rounded-full bg-[#285c48] px-4 py-2.5 text-xs font-bold text-white">Detail &amp; Booking →</a></div></div>
            </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
