@extends('layouts.site', ['title' => 'Booking Ruangan — GoStudy'])

@section('content')
<section class="mx-auto max-w-6xl px-5 py-10 lg:px-8 lg:py-14">
    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">RESERVASI RUANG BELAJAR</p><h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Atur sesi fokusmu.</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-[#53605c]">Pilih cabang dan jadwal. Kami akan cek ketersediaan sebelum reservasi dikonfirmasi.</p>
    @if($errors->any())<div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><p class="font-bold">Periksa kembali data booking:</p><ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form id="booking-form" method="POST" action="{{ route('bookings.store') }}" class="mt-8 grid gap-6 lg:grid-cols-[1.25fr_.75fr]">
        @csrf
        <div class="space-y-6">
            <section class="rounded-3xl border border-[#d3d9c6] bg-white p-6 sm:p-8"><h2 class="font-display text-xl font-extrabold">1. Pilih lokasi &amp; waktu</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold">Lokasi cabang<select id="branch_id" name="branch_id" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal"><option value="">Pilih cabang</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id', $selectedBranch) == $branch->id)>{{ $branch->name }}</option>@endforeach</select></label>
                    <label class="text-sm font-bold">Ruangan<select id="room_id" name="room_id" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal"><option value="">Pilih ruangan</option>@foreach($rooms as $room)<option data-branch="{{ $room->branch_id }}" value="{{ $room->id }}" data-price="{{ $room->price_per_hour }}" @selected(old('room_id', $selectedRoom) == $room->id)>{{ $room->name }} · {{ $room->branch->name }}</option>@endforeach</select></label>
                    <label class="text-sm font-bold">Tanggal<input id="booking_date" name="booking_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('booking_date', now()->addDay()->toDateString()) }}" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal"></label>
                    <label class="text-sm font-bold">Waktu mulai<input id="start_time" name="start_time" type="time" value="{{ old('start_time', '09:00') }}" required class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal"></label>
                    <label class="text-sm font-bold sm:col-span-2">Durasi
                        <select id="duration_hours" name="duration_hours" class="mt-2 w-full rounded-xl border border-[#cbd3c2] bg-white px-4 py-3 font-normal">@for($hour = 1; $hour <= 12; $hour++)<option value="{{ $hour }}" @selected(old('duration_hours', 2) == $hour)>{{ $hour }} jam</option>@endfor</select>
                    </label>
                </div>
                <button id="check-availability" type="button" class="mt-5 rounded-full border border-[#03695E] px-5 py-3 text-sm font-bold text-[#03695E] hover:bg-[#E6E9D8]">Cek ketersediaan jadwal</button>
                <p id="availability-message" aria-live="polite" class="mt-3 text-sm text-[#53605c]">Pilih ruangan dan waktu, lalu cek jadwal.</p>
            </section>
            <section class="rounded-3xl border border-[#d3d9c6] bg-white p-6 sm:p-8"><h2 class="font-display text-xl font-extrabold">2. Pembayaran</h2><p class="mt-2 text-sm text-[#53605c]">Pilih metode pembayaran yang akan digunakan.</p>
                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">@foreach(['gopay' => 'GoPay', 'ovo' => 'OVO', 'dana' => 'DANA', 'qris' => 'QRIS'] as $value => $label)<label class="cursor-pointer"><input class="peer sr-only" type="radio" name="payment_method" value="{{ $value }}" required @checked(old('payment_method') === $value)><span class="block rounded-2xl border border-[#d3d9c6] px-3 py-4 text-center text-sm font-bold peer-checked:border-[#03695E] peer-checked:bg-[#E6E9D8] peer-checked:text-[#03695E]">{{ $label }}</span></label>@endforeach</div>
                <p class="mt-4 text-xs leading-5 text-[#53605c]">Status pembayaran akan tercatat sebagai menunggu konfirmasi. Integrasi gateway pembayaran dapat diaktifkan pada tahap berikutnya.</p>
            </section>
        </div>
        <aside class="h-fit rounded-3xl border border-[#d3d9c6] bg-white p-6 sm:p-8 lg:sticky lg:top-32"><h2 class="font-display text-xl font-extrabold">Ringkasan biaya</h2><div class="mt-5 space-y-3 text-sm"><div class="flex justify-between gap-4"><span class="text-[#53605c]">Ruangan</span><span id="summary-room" class="text-right font-semibold">Pilih ruangan</span></div><div class="flex justify-between"><span class="text-[#53605c]">Durasi</span><span id="summary-duration" class="font-semibold">2 jam</span></div><div class="flex justify-between"><span class="text-[#53605c]">Biaya Sewa Ruangan</span><span id="summary-subtotal" class="font-semibold">—</span></div>
                <div class="border-t border-[#d3d9c6] pt-3"><div class="flex justify-between"><span class="font-semibold">Pesanan F&amp;B</span><span id="summary-fnb-subtotal" class="font-semibold">Rp{{ number_format($fnbSubtotal, 0, ',', '.') }}</span></div><p class="mt-2 text-xs text-[#53605c]">Gunakan tombol + atau − untuk mengatur menu tanpa meninggalkan booking.</p><p id="fnb-feedback" aria-live="polite" class="mt-2 text-xs text-[#53605c]"></p><div class="mt-3 max-h-72 space-y-2 overflow-y-auto pr-1">
                    @foreach($menuItems as $fnbItem)
                        <div id="fnb-row-{{ $fnbItem->id }}" class="flex items-center justify-between gap-3 rounded-xl bg-[#E6E9D8] p-3" data-fnb-item-row data-menu-item-id="{{ $fnbItem->id }}"><div class="min-w-0"><p class="truncate text-xs font-bold">{{ $fnbItem->name }}</p><p class="mt-1 text-[11px] text-[#53605c]">Rp{{ number_format($fnbItem->price, 0, ',', '.') }} / item · Subtotal <span data-fnb-line-subtotal>Rp{{ number_format($fnbItem->price * $fnbItem->cart_quantity, 0, ',', '.') }}</span></p></div><div class="flex shrink-0 items-center gap-2"><button type="button" data-fnb-adjust data-delta="-1" aria-label="Kurangi {{ $fnbItem->name }}" @disabled($fnbItem->cart_quantity === 0) class="grid size-8 place-items-center rounded-full border border-[#03695E] text-lg font-bold text-[#03695E] disabled:cursor-not-allowed disabled:opacity-40">−</button><span data-fnb-quantity class="w-5 text-center text-sm font-extrabold">{{ $fnbItem->cart_quantity }}</span><button type="button" data-fnb-adjust data-delta="1" aria-label="Tambah {{ $fnbItem->name }}" class="grid size-8 place-items-center rounded-full bg-[#03695E] text-lg font-bold text-white">+</button></div></div>
                    @endforeach
                </div></div>                <div class="flex justify-between text-[#6EAF5F]"><span>Diskon Student Pass (10%)</span><span id="summary-discount">− Rp0</span></div></div>
            <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-2xl bg-[#E6E9D8] p-4 text-sm"><input id="student_pass_used" name="student_pass_used" type="checkbox" value="1" class="mt-1 accent-[#03695E]" @checked(old('student_pass_used'))><span><strong class="block">Gunakan diskon Student Pass</strong><span class="mt-1 block text-xs leading-5 text-[#53605c]">Potongan 10% untuk pemegang Monthly Pass.</span></span></label>
            <div class="mt-6 flex items-end justify-between border-t border-[#d3d9c6] pt-5"><span class="text-sm font-bold">Total</span><strong id="summary-total" class="font-display text-2xl">—</strong></div>
            <button id="submit-booking" type="submit" disabled class="mt-6 w-full cursor-not-allowed rounded-full bg-[#66716D] px-6 py-3.5 text-sm font-extrabold text-white">Konfirmasi Booking</button><p class="mt-3 text-center text-[11px] leading-5 text-[#66716D]">Pastikan jadwal tersedia sebelum mengonfirmasi. Harga dihitung ulang di server.</p>
        </aside>
    </form>
</section>
<script>
(() => {
    const form = document.getElementById('booking-form');
    const branch = document.getElementById('branch_id');
    const room = document.getElementById('room_id');
    const date = document.getElementById('booking_date');
    const time = document.getElementById('start_time');
    const duration = document.getElementById('duration_hours');
    const pass = document.getElementById('student_pass_used');
    const message = document.getElementById('availability-message');
    const submit = document.getElementById('submit-booking');
    const money = value => 'Rp' + new Intl.NumberFormat('id-ID').format(value || 0);
    let fnbSubtotal = @json($fnbSubtotal);
    let available = false;

    function updatePrice() {
        const selected = room.selectedOptions[0];
        const price = Number(selected?.dataset.price || 0) * Number(duration.value || 0);
        const discount = pass.checked ? Math.floor(price * .10) : 0;
        document.getElementById('summary-room').textContent = selected?.value ? selected.textContent.split(' · ')[0] : 'Pilih ruangan';
        document.getElementById('summary-duration').textContent = `${duration.value} jam`;
        document.getElementById('summary-subtotal').textContent = selected?.value ? money(price) : '—';
        document.getElementById('summary-discount').textContent = '− ' + money(discount);
        document.getElementById('summary-total').textContent = selected?.value ? money(price - discount + fnbSubtotal) : '—';
    }
    function invalidate() {
        available = false;
        submit.disabled = true;
        submit.className = 'mt-6 w-full cursor-not-allowed rounded-full bg-[#66716D] px-6 py-3.5 text-sm font-extrabold text-white';
        message.textContent = 'Jadwal berubah. Cek ketersediaan kembali.';
        message.className = 'mt-3 text-sm text-[#53605c]';
        updatePrice();
    }
    room.addEventListener('change', () => {
        const branchId = room.selectedOptions[0]?.dataset.branch;
        if (branchId) branch.value = branchId;
        invalidate();
    });
    branch.addEventListener('change', () => {
        if (room.selectedOptions[0]?.dataset.branch !== branch.value) room.value = '';
        invalidate();
    });
    [date, time, duration].forEach(el => el.addEventListener('change', invalidate));
    pass.addEventListener('change', updatePrice);

    document.querySelectorAll('[data-fnb-adjust]').forEach(button => {
        button.addEventListener('click', async () => {
            const row = button.closest('[data-fnb-item-row]');
            const controls = row.querySelectorAll('[data-fnb-adjust]');
            controls.forEach(control => { control.disabled = true; });
            const feedback = document.getElementById('fnb-feedback');
            feedback.textContent = 'Memperbarui pesanan…';
            feedback.className = 'mt-2 text-xs text-[#53605c]';
            try {
                const response = await fetch(`{{ route('menu.cart.adjust') }}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new URLSearchParams({menu_item_id: row.dataset.menuItemId, delta: button.dataset.delta}),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || 'Menu belum bisa diperbarui.');
                row.querySelector('[data-fnb-quantity]').textContent = data.quantity;
                row.querySelector('[data-fnb-line-subtotal]').textContent = money(data.line_subtotal);
                row.querySelector('[data-fnb-adjust][data-delta="-1"]').disabled = data.quantity === 0;
                fnbSubtotal = data.fnb_subtotal;
                document.getElementById('summary-fnb-subtotal').textContent = money(fnbSubtotal);
                feedback.textContent = 'Pesanan F&B diperbarui.';
                updatePrice();
            } catch (error) {
                feedback.textContent = error.message;
                feedback.className = 'mt-2 text-xs text-red-700';
            } finally {
                row.querySelectorAll('[data-fnb-adjust]').forEach(control => {
                    if (control.dataset.delta === '-1') control.disabled = Number(row.querySelector('[data-fnb-quantity]').textContent) === 0;
                    else control.disabled = false;
                });
            }
        });
    });

    document.getElementById('check-availability').addEventListener('click', async () => {
        if (!branch.value || !room.value || !date.value || !time.value) {
            message.textContent = 'Lengkapi cabang, ruangan, tanggal, dan waktu terlebih dahulu.';
            message.className = 'mt-3 text-sm text-red-600';
            return;
        }
        const params = new URLSearchParams(new FormData(form));
        params.delete('_token');
        message.textContent = 'Memeriksa jadwal…';
        try {
            const response = await fetch(`{{ route('bookings.availability') }}?${params}`, {headers: {'Accept': 'application/json'}});
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || 'Jadwal belum bisa diperiksa.');
            available = data.available;
            message.textContent = available ? `Jadwal tersedia · ${data.room}` : 'Maaf, jadwal tersebut sudah dipesan. Pilih waktu lain.';
            message.className = `mt-3 text-sm ${available ? 'text-emerald-700' : 'text-red-600'}`;
            submit.disabled = !available;
            submit.className = `mt-6 w-full rounded-full px-6 py-3.5 text-sm font-extrabold text-white ${available ? 'bg-[#03695E] hover:bg-[#02574f]' : 'cursor-not-allowed bg-[#66716D]'}`;
            updatePrice();
        } catch (error) {
            available = false;
            message.textContent = error.message;
            message.className = 'mt-3 text-sm text-red-600';
            submit.disabled = true;
        }
    });
    form.addEventListener('submit', event => { if (!available) { event.preventDefault(); message.textContent = 'Cek ketersediaan sebelum mengonfirmasi booking.'; } });
    updatePrice();
})();
</script>
@endsection
