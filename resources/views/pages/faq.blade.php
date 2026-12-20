@extends('layouts.site', ['title' => 'FAQ — GoStudy'])

@section('content')
<section class="mx-auto max-w-4xl px-5 py-12 lg:py-16">
    <div class="text-center"><p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#6EAF5F]">BANTUAN GOSTUDY</p><h1 class="mt-3 font-display text-4xl font-extrabold">Pertanyaan umum.</h1><p class="mt-3 text-sm leading-6 text-[#53605c]">Informasi singkat seputar ruang belajar, booking, dan fasilitas.</p></div>
    <div class="mt-9 divide-y divide-[#d3d9c6] border-y border-[#d3d9c6]">
        @foreach([
            ['Bagaimana cara booking ruangan?', 'Pilih cabang dan ruang, tentukan tanggal, waktu, dan durasi. Cek ketersediaan lalu pilih metode pembayaran untuk mengirim booking.'],
            ['Bagaimana cara reschedule atau membatalkan booking?', 'Untuk saat ini reschedule dan pembatalan mandiri belum tersedia di aplikasi. Hubungi cabang melalui detail kontak yang tercantum pada konfirmasi booking untuk meminta bantuan.'],
            ['Metode pembayaran apa yang tersedia?', 'Form booking menyediakan GoPay, OVO, DANA, dan QRIS. Status pembayaran tercatat menunggu konfirmasi; gateway pembayaran belum terintegrasi.'],
            ['Apakah Student Pass bisa digunakan di cabang berbeda?', 'Pilihan diskon Student Pass tersedia saat booking di cabang GoStudy aktif. Diskon 10% dihitung dari biaya sewa ruangan dan tidak mencakup F&B.'],
            ['Bagaimana cara memesan makanan dan minuman?', 'Pilih menu di Katalog F&B, atur jumlahnya, lalu tekan Pesan Sekarang untuk checkout F&B mandiri atau lanjutkan ke booking ruangan. Pesanan dan subtotal akan mengikuti alur yang dipilih.'],
            ['Bolehkah membawa makanan dari luar?', 'Aturan makanan dapat berbeda di tiap cabang. Tanyakan kepada petugas cabang sebelum membawa makanan dari luar.'],
            ['Apakah tersedia Wi-Fi dan stopkontak?', 'Fasilitas berbeda menurut tipe ruang. Periksa daftar fasilitas pada detail ruang; beberapa ruang menyediakan Wi-Fi cepat dan stopkontak.'],
            ['Bisakah saya booking untuk belajar sendiri atau kelompok?', 'Bisa. Pilih Focus Pod atau Study Room untuk sesi mandiri, dan Group Meeting Room untuk diskusi kelompok. Kapasitas tercantum pada kartu dan detail ruangan.'],
        ] as [$question, $answer])
            <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-[#17211F]">{{ $question }}<span class="text-xl text-[#03695E] transition group-open:rotate-45">+</span></summary><p class="mt-3 max-w-3xl text-sm leading-6 text-[#53605c]">{{ $answer }}</p></details>
        @endforeach
    </div>
</section>
@endsection
