@extends('layouts.site', ['title' => 'Katalog F&B — GoStudy'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">TEMAN SAAT BELAJAR</p>
    <div class="mt-3"><h1 class="font-display text-4xl font-extrabold tracking-tight">Katalog F&amp;B</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Temukan kopi dan teh, minuman dingin, serta camilan untuk menemani sesi fokusmu.</p></div>
    @if(session('status'))<p class="mt-5 rounded-2xl bg-[#E6E9D8] px-4 py-3 text-sm font-semibold text-[#03695E]">{{ session('status') }}</p>@endif
    @if($errors->any())<p class="mt-5 rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
    @forelse($categories as $category => $items)
        <section class="mt-10" aria-label="{{ $category }}">
            <div class="mb-5 flex items-end justify-between"><div><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">MENU GOSTUDY</p><h2 class="mt-2 font-display text-2xl font-extrabold">{{ $category }}</h2></div><span class="text-xs font-semibold text-[#53605c]">{{ $items->count() }} pilihan</span></div>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($items as $item)
                    <article class="overflow-hidden rounded-3xl border border-[#d3d9c6] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="h-44 rounded-t-3xl bg-[#E6E9D8] sm:h-48"><img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-full w-full rounded-t-3xl object-cover" loading="lazy" onerror="this.onerror=null;this.style.display='none';"></div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-extrabold">{{ $item->name }}</h3>
                            <p class="mt-2 min-h-10 text-sm leading-5 text-[#53605c]">{{ $item->description }}</p>
                            <div class="mt-5 flex items-center justify-between border-t border-[#d3d9c6] pt-4"><span class="rounded-full bg-[#E6E9D8] px-3 py-1.5 text-xs font-semibold text-[#53605c]">{{ $item->category }}</span><strong class="font-display text-lg">Rp{{ number_format($item->price, 0, ',', '.') }}</strong></div>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <span class="text-xs font-semibold text-[#53605c]">Jumlah</span>
                                <div class="inline-flex items-center gap-3 rounded-full border border-[#cbd3c2] bg-[#E6E9D8] p-1.5">
                                    <button type="button" data-fnb-adjust="-1" data-menu-item="{{ $item->id }}" aria-label="Kurangi {{ $item->name }}" class="grid size-8 place-items-center rounded-full bg-white font-bold text-[#03695E]">−</button>
                                    <span data-cart-quantity="{{ $item->id }}" class="min-w-5 text-center text-sm font-extrabold">{{ $item->cart_quantity }}</span>
                                    <button type="button" data-fnb-adjust="1" data-menu-item="{{ $item->id }}" aria-label="Tambah {{ $item->name }}" class="grid size-8 place-items-center rounded-full bg-[#03695E] font-bold text-white">+</button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="mt-10 rounded-3xl border border-dashed border-[#cbd5ca] bg-white p-10 text-center"><p class="font-bold">Menu sedang disiapkan.</p><p class="mt-2 text-sm text-[#53605c]">Jalankan seeder katalog untuk memuat pilihan F&amp;B.</p></div>
    @endforelse
</section>
<aside class="fixed inset-x-4 bottom-4 z-40 mx-auto flex max-w-3xl items-center justify-between gap-4 rounded-2xl border border-[#cbd3c2] bg-white/95 p-4 shadow-xl backdrop-blur" aria-live="polite">
    <div><p class="text-xs font-semibold text-[#53605c]">Keranjang F&amp;B · <span id="fnb-cart-count">{{ $cartQuantity }}</span> item</p><p id="fnb-cart-subtotal" data-value="{{ $cartSubtotal }}" class="mt-1 font-display text-lg font-extrabold">Rp{{ number_format($cartSubtotal, 0, ',', '.') }}</p></div>
    <a href="{{ route('fnb-orders.create') }}" class="rounded-full bg-[#03695E] px-5 py-3 text-sm font-bold text-white hover:bg-[#02574f]">Pesan Sekarang</a>
</aside>
<script>
    const cartToken = document.querySelector('meta[name="csrf-token"]').content;
    const rupiah = value => 'Rp' + new Intl.NumberFormat('id-ID').format(value);
    document.querySelectorAll('[data-fnb-adjust]').forEach(button => button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const response = await fetch(@json(route('menu.cart.adjust')), {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cartToken},
                body: JSON.stringify({menu_item_id: Number(button.dataset.menuItem), delta: Number(button.dataset.fnbAdjust)})
            });
            if (!response.ok) throw new Error('Keranjang gagal diperbarui.');
            const result = await response.json();
            document.querySelector(`[data-cart-quantity="${result.menu_item_id}"]`).textContent = result.quantity;
            document.getElementById('fnb-cart-count').textContent = result.item_count;
            document.getElementById('fnb-cart-subtotal').textContent = rupiah(result.fnb_subtotal);
            document.getElementById('fnb-cart-subtotal').dataset.value = result.fnb_subtotal;
        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
        }
    }));
</script>
@endsection
