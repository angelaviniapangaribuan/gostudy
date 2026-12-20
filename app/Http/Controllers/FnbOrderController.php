<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\FnbOrder;
use App\Models\FnbOrderItem;
use App\Support\FnbCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FnbOrderController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = FnbCart::items($request);
        if ($items->isEmpty()) {
            return redirect()->route('menu.index')->withErrors(['cart' => 'Pilih setidaknya satu menu untuk melanjutkan.']);
        }

        return view('fnb-orders.create', [
            'items' => $items,
            'subtotal' => FnbCart::subtotal($items),
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('is_active', true)],
            'fulfillment_method' => ['required', Rule::in(['dine_in', 'takeaway'])],
            'payment_method' => ['required', Rule::in(['gopay', 'ovo', 'dana', 'qris'])],
        ]);
        $items = FnbCart::items($request);
        abort_if($items->isEmpty(), 422, 'Keranjang F&B kosong.');
        $subtotal = FnbCart::subtotal($items);

        $order = DB::transaction(function () use ($request, $data, $items, $subtotal) {
            $order = FnbOrder::create([
                'order_code' => 'GF'.now()->format('ymd').Str::upper(Str::random(6)),
                'user_id' => $request->user()->id,
                'branch_id' => $data['branch_id'],
                'order_type' => 'fnb_only',
                'fulfillment_method' => $data['fulfillment_method'],
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                FnbOrderItem::create([
                    'fnb_order_id' => $order->id,
                    'menu_item_id' => $item->id,
                    'menu_item_name' => $item->name,
                    'quantity' => $item->cart_quantity,
                    'unit_price' => $item->price,
                    'subtotal' => $item->cart_subtotal,
                ]);
            }

            return $order;
        });

        $request->session()->forget(FnbCart::SESSION_KEY);

        return redirect()->route('fnb-orders.show', $order);
    }

    public function show(Request $request, FnbOrder $fnbOrder): View
    {
        abort_unless($fnbOrder->user_id === $request->user()->id, 403);
        $fnbOrder->load(['branch', 'items', 'user']);

        $method = $fnbOrder->fulfillment_method === 'dine_in'
            ? 'Dine-in (Area Kafe/Santai)'
            : 'Takeaway';
        $message = implode("\n", [
            'Konfirmasi Pesanan F&B GoStudy',
            'Kode Pesanan: '.$fnbOrder->order_code,
            'Nama Pemesan: '.$request->user()->name,
            'Lokasi Cabang: '.$fnbOrder->branch->name,
            'Metode: '.$method,
            'Rincian Item F&B:',
            ...$fnbOrder->items->map(fn ($item) => '- '.$item->menu_item_name.' | Qty: '.$item->quantity.' | Subtotal: Rp'.number_format($item->subtotal, 0, ',', '.'))->all(),
            'Total Pembayaran: Rp'.number_format($fnbOrder->total_amount, 0, ',', '.'),
        ]);
        $phone = preg_replace('/\D+/', '', (string) $fnbOrder->branch->whatsapp_phone);
        $whatsappUrl = 'https://wa.me/'.($phone ?: '').'?text='.urlencode($message);

        return view('fnb-orders.show', ['order' => $fnbOrder, 'whatsappUrl' => $whatsappUrl]);
    }
}
