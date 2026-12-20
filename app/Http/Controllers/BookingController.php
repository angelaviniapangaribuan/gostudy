<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingMenuItem;
use App\Models\Branch;
use App\Models\MenuItem;
use App\Models\Room;
use App\Support\FnbCart;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $cartItems = FnbCart::items($request);
        $cartQuantities = $cartItems->pluck('cart_quantity', 'id');
        $menuItems = MenuItem::query()->where('is_available', true)->orderBy('category')->orderBy('name')->get();
        $menuItems->each(function (MenuItem $item) use ($cartQuantities) {
            $item->cart_quantity = (int) ($cartQuantities[$item->id] ?? 0);
        });

        return view('bookings.create', [
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'rooms' => Room::query()->with('branch')->where('is_active', true)->orderBy('name')->get(),
            'selectedBranch' => $request->integer('branch_id'),
            'selectedRoom' => $request->integer('room_id'),
            'fnbItems' => $cartItems,
            'menuItems' => $menuItems,
            'fnbSubtotal' => FnbCart::subtotal($cartItems),
        ]);
    }

    public function availability(Request $request): JsonResponse
    {
        $data = $this->validatedBookingInput($request);
        $room = Room::query()->where('is_active', true)->findOrFail($data['room_id']);
        if ($room->branch_id !== (int) $data['branch_id']) {
            throw ValidationException::withMessages(['room_id' => 'Pilih ruangan yang tersedia di cabang tersebut.']);
        }
        [$start, $end] = $this->interval($data['booking_date'], $data['start_time'], (int) $data['duration_hours']);

        return response()->json([
            'available' => ! $this->hasConflict($room->id, $data['booking_date'], $start, $end),
            'room' => $room->name,
            'price_per_hour' => $room->price_per_hour,
            'subtotal' => $room->price_per_hour * (int) $data['duration_hours'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedBookingInput($request);
        $request->validate(['student_pass_used' => ['sometimes', 'boolean']]);
        $data['student_pass_used'] = $request->boolean('student_pass_used');
        $data['payment_method'] = $request->validate([
            'payment_method' => ['required', Rule::in(['gopay', 'ovo', 'dana', 'qris'])],
        ])['payment_method'];

        $cartItems = FnbCart::items($request);
        $fnbSubtotal = FnbCart::subtotal($cartItems);
        $booking = DB::transaction(function () use ($data, $request, $cartItems, $fnbSubtotal) {
            // Lock the room row so simultaneous requests cannot both claim the same time slot.
            $room = Room::query()->where('is_active', true)->lockForUpdate()->findOrFail($data['room_id']);
            abort_unless($room->branch_id === (int) $data['branch_id'], 422, 'Ruangan tidak berada di cabang yang dipilih.');

            [$start, $end] = $this->interval($data['booking_date'], $data['start_time'], (int) $data['duration_hours']);
            if ($this->hasConflict($room->id, $data['booking_date'], $start, $end)) {
                throw ValidationException::withMessages(['start_time' => 'Jadwal ini baru saja dipesan. Silakan pilih waktu lain.']);
            }

            $subtotal = $room->price_per_hour * (int) $data['duration_hours'];
            $discount = $data['student_pass_used'] ? (int) floor($subtotal * 0.10) : 0;

            $booking = Booking::create([
                'booking_code' => 'GS'.now()->format('ymd').Str::upper(Str::random(5)),
                'user_id' => $request->user()->id,
                'branch_id' => $room->branch_id,
                'room_id' => $room->id,
                'booking_date' => $data['booking_date'],
                'start_time' => $start,
                'end_time' => $end,
                'duration_hours' => $data['duration_hours'],
                'subtotal' => $subtotal,
                'student_pass_used' => $data['student_pass_used'],
                'discount_amount' => $discount,
                'fnb_subtotal' => $fnbSubtotal,
                'total_amount' => $subtotal - $discount + $fnbSubtotal,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                BookingMenuItem::create([
                    'booking_id' => $booking->id,
                    'menu_item_id' => $item->id,
                    'menu_item_name' => $item->name,
                    'quantity' => $item->cart_quantity,
                    'unit_price' => $item->price,
                    'subtotal' => $item->cart_subtotal,
                ]);
            }

            return $booking;
        });

        $request->session()->forget(FnbCart::SESSION_KEY);
        return redirect()->route('bookings.show', $booking);
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        $booking->load(['branch', 'room', 'fnbItems']);

        $message = implode("\n", [
            'Halo GoStudy, saya ingin mengirim detail booking.',
            'Kode: '.$booking->booking_code,
            'Cabang: '.$booking->branch->name,
            'Ruangan: '.$booking->room->name,
            'Tanggal: '.$booking->booking_date->format('d-m-Y'),
            'Waktu: '.substr($booking->start_time, 0, 5).' - '.substr($booking->end_time, 0, 5),
            'Biaya sewa ruangan: Rp'.number_format($booking->subtotal, 0, ',', '.'),
            'Pesanan F&B: '.($booking->fnbItems->isNotEmpty()
                ? $booking->fnbItems->map(fn ($item) => $item->menu_item_name.' x '.$item->quantity.' = Rp'.number_format($item->subtotal, 0, ',', '.'))->implode('; ')
                : 'Tidak ada'),
            'Total: Rp'.number_format($booking->total_amount, 0, ',', '.'),
            'Subtotal F&B: Rp'.number_format($booking->fnb_subtotal, 0, ',', '.'),
            'Pembayaran: '.strtoupper($booking->payment_method),
            'Detail: '.route('bookings.show', $booking),
        ]);
        $phone = preg_replace('/\D+/', '', (string) $booking->branch->whatsapp_phone);
        $whatsappUrl = 'https://wa.me/'.($phone ?: '').'?text='.rawurlencode($message);

        return view('bookings.show', compact('booking', 'whatsappUrl'));
    }

    private function validatedBookingInput(Request $request): array
    {
        return $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('is_active', true)],
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')->where('is_active', true)],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'between:1,12'],
        ]);
    }

    private function interval(string $date, string $startTime, int $duration): array
    {
        $start = Carbon::createFromFormat('!H:i', $startTime);
        if ($start->hour * 60 + $start->minute + ($duration * 60) >= 24 * 60) {
            throw ValidationException::withMessages(['duration_hours' => 'Durasi harus selesai pada hari yang sama.']);
        }

        if ($date === now()->toDateString() && Carbon::parse($date.' '.$startTime)->lte(now())) {
            throw ValidationException::withMessages(['start_time' => 'Untuk booking hari ini, pilih waktu yang belum lewat.']);
        }

        return [$start->format('H:i:s'), $start->copy()->addHours($duration)->format('H:i:s')];
    }

    private function hasConflict(int $roomId, string $date, string $start, string $end): bool
    {
        return Booking::query()->where('room_id', $roomId)
            ->whereDate('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();
    }
}
