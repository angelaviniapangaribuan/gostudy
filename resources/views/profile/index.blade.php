@extends('layouts.site', ['title' => 'Profil & Riwayat Pesanan — GoStudy'])

@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">AKUN GOSTUDY</p>
    <h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Profil Saya</h1>
    @if(session('status'))<p class="mt-5 rounded-2xl bg-[#E6E9D8] px-4 py-3 text-sm font-semibold text-[#03695E]">{{ session('status') }}</p>@endif
    @if($errors->any())<p class="mt-5 rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif

    <section class="mt-7 rounded-3xl border border-[#d3d9c6] bg-white p-6 shadow-sm sm:p-8" aria-labelledby="account-heading">
        <h2 id="account-heading" class="font-display text-xl font-extrabold">Informasi Akun</h2>
        <div class="mt-5 flex items-center gap-4 border-b border-[#d3d9c6] pb-6">
            <span class="grid size-16 shrink-0 place-items-center rounded-full bg-[#03695E] font-display text-xl font-extrabold text-white" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
            <div class="min-w-0"><p class="font-display text-xl font-extrabold">{{ auth()->user()->name }}</p><p class="mt-1 truncate text-sm text-[#53605c]">{{ auth()->user()->email }}</p></div>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="mt-2">
            @csrf
            @method('PATCH')
            <div class="divide-y divide-[#d3d9c6]">
                <label class="grid gap-2 py-4 text-sm sm:grid-cols-[minmax(9rem,.45fr)_1fr] sm:items-center"><span class="font-bold">Nama Lengkap</span><span class="flex flex-col gap-2 sm:flex-row"><input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required minlength="2" maxlength="100" class="w-full rounded-xl border border-[#cbd3c2] px-4 py-2.5 text-sm"><button type="submit" class="shrink-0 rounded-full bg-[#03695E] px-5 py-2.5 text-xs font-extrabold text-white hover:bg-[#02574f]">Simpan Nama</button></span></label>
                <div class="grid gap-2 py-4 text-sm sm:grid-cols-[minmax(9rem,.45fr)_1fr] sm:items-center"><span class="font-bold">Email</span><span class="break-all text-[#53605c]">{{ auth()->user()->email }}</span></div>
                @if(auth()->user()->getAttribute('phone'))<div class="grid gap-2 py-4 text-sm sm:grid-cols-[minmax(9rem,.45fr)_1fr] sm:items-center"><span class="font-bold">No. Handphone</span><span class="text-[#53605c]">{{ auth()->user()->getAttribute('phone') }}</span></div>@endif
                <div class="grid gap-2 py-4 text-sm sm:grid-cols-[minmax(9rem,.45fr)_1fr] sm:items-center"><span class="font-bold">Student Pass</span><span><span @class(['inline-flex rounded-full px-3 py-1.5 text-xs font-extrabold', 'bg-[#E6E9D8] text-[#03695E]' => $studentPassActive, 'bg-[#eef1ea] text-[#53605c]' => ! $studentPassActive])>{{ $studentPassActive ? 'Aktif' : 'Belum Aktif' }}</span></span></div>
            </div>
        </form>
    </section>

    <section class="mt-10" aria-labelledby="history-heading">
        <div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#239ECA]">AKTIVITASMU</p><h2 id="history-heading" class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Riwayat Pesanan</h2><p class="mt-2 text-sm leading-6 text-[#53605c]">Booking ruangan dan pesanan F&amp;B mandiri tersimpan di sini.</p></div>
        <div class="mt-6 space-y-4">
            @forelse($history as $entry)
                @if($entry instanceof \App\Models\FnbOrder)
                    <article class="rounded-3xl border border-[#d3d9c6] bg-white p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3"><div><span class="inline-flex rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-extrabold text-[#03695E]">Pesanan F&amp;B</span><h3 class="mt-3 font-display text-lg font-extrabold">{{ $entry->order_code }}</h3><p class="mt-1 text-xs text-[#53605c]">{{ $entry->created_at->format('d M Y, H:i') }} · {{ $entry->branch->name }}</p></div><strong class="font-display text-lg">Rp{{ number_format($entry->total_amount, 0, ',', '.') }}</strong></div>
                        <p class="mt-3 text-sm text-[#53605c]">{{ $entry->items->map(fn ($item) => $item->menu_item_name.' × '.$item->quantity)->implode(', ') }} · {{ $entry->fulfillment_method === 'dine_in' ? 'Dine-in' : 'Takeaway' }}</p>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">Status: {{ ucfirst($entry->status) }} · Pembayaran {{ ucfirst($entry->payment_status) }}</span><a href="{{ route('fnb-orders.show', $entry) }}" class="text-sm font-extrabold text-[#03695E]">Detail / Konfirmasi WA →</a></div>
                    </article>
                @else
                    <article class="rounded-3xl border border-[#d3d9c6] bg-white p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3"><div><span class="inline-flex rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-extrabold text-[#03695E]">Booking Ruangan</span><h3 class="mt-3 font-display text-lg font-extrabold">{{ $entry->booking_code }}</h3><p class="mt-1 text-xs text-[#53605c]">{{ $entry->booking_date->format('d M Y') }} · {{ $entry->branch->name }}</p></div><strong class="font-display text-lg">Rp{{ number_format($entry->total_amount, 0, ',', '.') }}</strong></div>
                        <p class="mt-3 text-sm text-[#53605c]">{{ $entry->room->name }} · {{ substr($entry->start_time, 0, 5) }}–{{ substr($entry->end_time, 0, 5) }}</p>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#d3d9c6] pt-4"><span class="text-xs font-semibold text-[#53605c]">Status: {{ ucfirst($entry->status) }} · Pembayaran {{ ucfirst($entry->payment_status) }}</span><a href="{{ route('bookings.show', $entry) }}" class="text-sm font-extrabold text-[#03695E]">Detail booking →</a></div>
                    </article>
                @endif
            @empty
                <div class="rounded-3xl border border-dashed border-[#cbd3c2] bg-white p-7 sm:p-9"><p class="font-bold">Belum ada riwayat pesanan.</p><p class="mt-2 text-sm text-[#53605c]">Mulai dengan booking ruangan atau pilih menu F&amp;B.</p><div class="mt-5 flex flex-wrap gap-3"><a href="{{ route('rooms.index') }}" class="rounded-full bg-[#03695E] px-5 py-3 text-sm font-bold text-white hover:bg-[#02574f]">Mulai Booking</a><a href="{{ route('menu.index') }}" class="rounded-full border border-[#239ECA] px-5 py-3 text-sm font-bold text-[#03695E] hover:bg-[#E6E9D8]">Pesan F&amp;B</a></div></div>
            @endforelse
        </div>
    </section>
</section>
@endsection
