@extends('layouts.site', ['title' => 'Profil & Riwayat Pesanan — GoStudy'])

@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">AKUN GOSTUDY</p>
    <h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Riwayat Pesanan</h1>
    <p class="mt-3 text-sm leading-6 text-[#53605c]">Booking ruangan dan pesanan F&amp;B mandiri tersimpan di sini.</p>
    <div class="mt-8 space-y-4">
        @forelse($history as $entry)
            @if($entry instanceof \App\Models\FnbOrder)
                <article class="rounded-3xl border border-[#d3d9c6] bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><span class="inline-flex rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-extrabold text-[#03695E]">Pesanan F&amp;B</span><h2 class="mt-3 font-display text-lg font-extrabold">{{ $entry->order_code }}</h2><p class="mt-1 text-xs text-[#53605c]">{{ $entry->created_at->format('d M Y, H:i') }} · {{ $entry->branch->name }}</p></div><strong class="font-display text-lg">Rp{{ number_format($entry->total_amount, 0, ',', '.') }}</strong></div>
                    <p class="mt-3 text-sm text-[#53605c]">{{ $entry->items->map(fn ($item) => $item->menu_item_name.' × '.$item->quantity)->implode(', ') }} · {{ $entry->fulfillment_method === 'dine_in' ? 'Dine-in' : 'Takeaway' }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">Status: {{ ucfirst($entry->status) }} · Pembayaran {{ ucfirst($entry->payment_status) }}</span><a href="{{ route('fnb-orders.show', $entry) }}" class="text-sm font-extrabold text-[#03695E]">Detail pesanan →</a></div>
                </article>
            @else
                <article class="rounded-3xl border border-[#d3d9c6] bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><span class="inline-flex rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-extrabold text-[#03695E]">Booking Ruangan</span><h2 class="mt-3 font-display text-lg font-extrabold">{{ $entry->booking_code }}</h2><p class="mt-1 text-xs text-[#53605c]">{{ $entry->booking_date->format('d M Y') }} · {{ $entry->branch->name }}</p></div><strong class="font-display text-lg">Rp{{ number_format($entry->total_amount, 0, ',', '.') }}</strong></div>
                    <p class="mt-3 text-sm text-[#53605c]">{{ $entry->room->name }} · {{ substr($entry->start_time, 0, 5) }}–{{ substr($entry->end_time, 0, 5) }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">Status: {{ ucfirst($entry->status) }} · Pembayaran {{ ucfirst($entry->payment_status) }}</span><a href="{{ route('bookings.show', $entry) }}" class="text-sm font-extrabold text-[#03695E]">Detail booking →</a></div>
                </article>
            @endif
        @empty
            <div class="rounded-3xl border border-dashed border-[#cbd3c2] bg-white p-10 text-center"><p class="font-bold">Belum ada riwayat pesanan.</p><a href="{{ route('menu.index') }}" class="mt-4 inline-flex rounded-full bg-[#03695E] px-5 py-3 text-sm font-bold text-white">Jelajahi Katalog F&amp;B</a></div>
        @endforelse
    </div>
</section>
@endsection
