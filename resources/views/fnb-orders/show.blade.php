@extends('layouts.site', ['title' => 'Pesanan F&B '.$order->order_code.' — GoStudy'])

@section('content')
<section class="mx-auto max-w-3xl px-5 py-12 lg:px-8">
    <div class="rounded-3xl border border-[#d3d9c6] bg-white p-6 shadow-sm sm:p-9">
        <span class="inline-flex rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-extrabold text-[#03695E]">Pesanan F&amp;B · Tanpa Ruangan</span>
        <h1 class="mt-5 font-display text-3xl font-extrabold">Pesanan diterima.</h1>
        <p class="mt-2 text-sm leading-6 text-[#53605c]">Simpan kode pesanan ini. Pembayaran menunggu konfirmasi dari GoStudy.</p>
        <div class="mt-6 grid gap-4 rounded-2xl bg-[#E6E9D8] p-5 sm:grid-cols-2">
            <div><p class="text-xs text-[#53605c]">Kode pesanan</p><p class="mt-1 font-bold">{{ $order->order_code }}</p></div>
            <div><p class="text-xs text-[#53605c]">Cabang</p><p class="mt-1 font-bold">{{ $order->branch->name }}</p></div>
            <div><p class="text-xs text-[#53605c]">Pengambilan</p><p class="mt-1 font-bold">{{ $order->fulfillment_method === 'dine_in' ? 'Dine-in · Area Kafe/Santai' : 'Takeaway' }}</p></div>
            <div><p class="text-xs text-[#53605c]">Pembayaran</p><p class="mt-1 font-bold">{{ strtoupper($order->payment_method) }} · {{ ucfirst($order->payment_status) }}</p></div>
        </div>
        <div class="mt-6 rounded-2xl border border-[#d3d9c6] p-5"><h2 class="font-display text-lg font-extrabold">Rincian pesanan</h2>
            @foreach($order->items as $item)<div class="mt-3 flex justify-between gap-3 text-sm"><span>{{ $item->menu_item_name }} × {{ $item->quantity }}</span><span class="whitespace-nowrap">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span></div>@endforeach
            <div class="mt-4 flex justify-between border-t border-[#d3d9c6] pt-4 font-extrabold"><span>Total Pembayaran</span><span>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span></div>
        </div>
        <a href="{{ route('profile.index') }}" class="mt-6 inline-flex rounded-full bg-[#03695E] px-5 py-3 text-sm font-bold text-white hover:bg-[#02574f]">Lihat riwayat pesanan</a>
    </div>
</section>
@endsection
