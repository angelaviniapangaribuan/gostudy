@extends('layouts.site', ['title' => 'Checkout Pesanan F&B — GoStudy'])

@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">PESAN TANPA BOOKING RUANGAN</p>
    <h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Checkout F&amp;B</h1>
    <p class="mt-3 text-sm leading-6 text-[#53605c]">Pilih cabang dan cara pengambilan. Pesanan ini berdiri sendiri tanpa biaya sewa ruangan.</p>
    @if($errors->any())<div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('fnb-orders.store') }}" class="mt-8 grid gap-6 lg:grid-cols-[1fr_.85fr]">
        @csrf
        <section class="rounded-3xl border border-[#d3d9c6] bg-white p-6 sm:p-8">
            <h2 class="font-display text-xl font-extrabold">Detail pesanan</h2>
            <label class="mt-5 block text-sm font-bold">Lokasi cabang
                <select name="branch_id" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal">
                    <option value="">Pilih cabang GoStudy</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }} — {{ $branch->city }}</option>@endforeach
                </select>
            </label>
            <fieldset class="mt-6"><legend class="text-sm font-bold">Metode pengambilan</legend><div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#d3d9c6] p-4"><input type="radio" name="fulfillment_method" value="dine_in" @checked(old('fulfillment_method', 'dine_in') === 'dine_in') required class="mt-1 accent-[#03695E]"><span><strong class="block text-sm">Dine-in</strong><span class="mt-1 block text-xs leading-5 text-[#53605c]">Area Kafe/Santai</span></span></label>
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#d3d9c6] p-4"><input type="radio" name="fulfillment_method" value="takeaway" @checked(old('fulfillment_method') === 'takeaway') required class="mt-1 accent-[#03695E]"><span><strong class="block text-sm">Takeaway</strong><span class="mt-1 block text-xs leading-5 text-[#53605c]">Dibawa pergi</span></span></label>
            </div></fieldset>
            <label class="mt-6 block text-sm font-bold">Metode pembayaran
                <select name="payment_method" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal">
                    @foreach(['qris' => 'QRIS', 'gopay' => 'GoPay', 'ovo' => 'OVO', 'dana' => 'DANA'] as $value => $label)<option value="{{ $value }}" @selected(old('payment_method', 'qris') === $value)>{{ $label }}</option>@endforeach
                </select>
            </label>
        </section>
        <aside class="h-fit rounded-3xl border border-[#d3d9c6] bg-white p-6 sm:p-8">
            <h2 class="font-display text-xl font-extrabold">Ringkasan pesanan</h2>
            <div class="mt-5 space-y-4">
                @foreach($items as $item)
                    <div class="flex items-start justify-between gap-4 border-b border-[#d3d9c6] pb-4">
                        <div><p class="text-sm font-bold">{{ $item->name }}</p><p class="mt-1 text-xs text-[#53605c]">Rp{{ number_format($item->price, 0, ',', '.') }} per item</p><div class="mt-2 inline-flex items-center gap-2 rounded-full bg-[#E6E9D8] p-1"><button type="button" data-fnb-adjust="-1" data-menu-item="{{ $item->id }}" aria-label="Kurangi {{ $item->name }}" class="grid size-7 place-items-center rounded-full bg-white font-bold text-[#03695E]">−</button><span data-cart-quantity="{{ $item->id }}" class="min-w-5 text-center text-xs font-extrabold">{{ $item->cart_quantity }}</span><button type="button" data-fnb-adjust="1" data-menu-item="{{ $item->id }}" aria-label="Tambah {{ $item->name }}" class="grid size-7 place-items-center rounded-full bg-[#03695E] font-bold text-white">+</button></div></div>
                        <strong data-line-subtotal="{{ $item->id }}" class="whitespace-nowrap pt-1 text-sm">Rp{{ number_format($item->cart_subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex justify-between font-display text-lg font-extrabold"><span>Total Pesanan</span><span id="fnb-checkout-total" data-value="{{ $subtotal }}">Rp{{ number_format($subtotal, 0, ',', '.') }}</span></div>
            <button id="confirm-fnb-order" type="submit" class="mt-6 w-full rounded-full bg-[#03695E] px-6 py-3.5 text-sm font-extrabold text-white hover:bg-[#02574f]">Konfirmasi Pesanan</button>
            <p class="mt-3 text-center text-xs leading-5 text-[#53605c]">Status pembayaran akan tercatat menunggu konfirmasi.</p>
        </aside>
    </form>
</section>
<script>
    const checkoutToken = document.querySelector('meta[name="csrf-token"]').content;
    const checkoutRupiah = value => 'Rp' + new Intl.NumberFormat('id-ID').format(value);
    document.querySelectorAll('[data-fnb-adjust]').forEach(button => button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const response = await fetch(@json(route('menu.cart.adjust')), {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': checkoutToken},
                body: JSON.stringify({menu_item_id: Number(button.dataset.menuItem), delta: Number(button.dataset.fnbAdjust)})
            });
            if (!response.ok) throw new Error('Keranjang gagal diperbarui.');
            const result = await response.json();
            document.querySelector(`[data-cart-quantity="${result.menu_item_id}"]`).textContent = result.quantity;
            document.querySelector(`[data-line-subtotal="${result.menu_item_id}"]`).textContent = checkoutRupiah(result.line_subtotal);
            document.getElementById('fnb-checkout-total').textContent = checkoutRupiah(result.fnb_subtotal);
            document.getElementById('fnb-checkout-total').dataset.value = result.fnb_subtotal;
            document.getElementById('confirm-fnb-order').disabled = result.item_count === 0;
        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
        }
    }));
</script>
@endsection
