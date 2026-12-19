@extends('layouts.site', ['title' => $room->name.' — GoStudy'])

@section('content')
<section class="mx-auto max-w-6xl px-5 py-10 lg:px-8 lg:py-14">
    <a href="{{ route('rooms.index') }}" class="text-sm font-bold text-[#52836a]">← Kembali ke katalog</a>
    <div class="mt-6 grid overflow-hidden rounded-[2rem] border border-[#e8e9e2] bg-white md:grid-cols-2">
        <div class="min-h-72 bg-cover bg-center md:min-h-[520px]" style="background-image:linear-gradient(0deg,rgba(20,32,28,.2),transparent),url('{{ $room->image_url }}')"></div>
        <div class="p-7 sm:p-10 lg:p-12"><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#718d6c]">{{ $room->branch->name }}</p><h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">{{ $room->name }}</h1><p class="mt-4 text-sm leading-6 text-[#768078]">{{ $room->description }}</p>
            <div class="mt-8 grid grid-cols-2 gap-3"><div class="rounded-2xl bg-[#f3f5f0] p-4"><p class="text-xs text-[#768078]">Kapasitas</p><p class="mt-1 font-bold">{{ $room->capacity }} orang</p></div><div class="rounded-2xl bg-[#f3f5f0] p-4"><p class="text-xs text-[#768078]">Harga</p><p class="mt-1 font-bold">Rp{{ number_format($room->price_per_hour, 0, ',', '.') }} / jam</p></div></div>
            <h2 class="mt-8 font-display text-lg font-extrabold">Fasilitas</h2><div class="mt-3 flex flex-wrap gap-2">@foreach($room->facilities ?? [] as $facility)<span class="rounded-full bg-[#edf3e8] px-3 py-2 text-xs font-semibold text-[#40554a]">{{ $facility }}</span>@endforeach</div>
            <p class="mt-8 border-t border-[#edf0e9] pt-5 text-sm text-[#68756d]">{{ $room->branch->address }}</p><a href="{{ route('bookings.create', ['branch_id' => $room->branch_id, 'room_id' => $room->id]) }}" class="mt-6 inline-flex w-full justify-center rounded-full bg-[#285c48] px-6 py-3.5 text-sm font-extrabold text-white hover:bg-[#1f4938]">Pilih jadwal &amp; Booking <span class="ml-2">↗</span></a>
        </div>
    </div>
</section>
@endsection
