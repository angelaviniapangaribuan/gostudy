<?php

namespace App\Support;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class FnbCart
{
    public const SESSION_KEY = 'fnb_cart';

    public static function items(Request $request): Collection
    {
        $cart = $request->session()->get(self::SESSION_KEY, []);

        return MenuItem::query()->where('is_available', true)->whereIn('id', array_keys($cart))
            ->orderBy('category')->orderBy('name')->get()->each(function (MenuItem $item) use ($cart) {
                $item->cart_quantity = (int) ($cart[$item->id] ?? 0);
                $item->cart_subtotal = $item->price * $item->cart_quantity;
            });
    }

    public static function subtotal(Collection $items): int
    {
        return (int) $items->sum('cart_subtotal');
    }

    public static function quantity(Collection $items): int
    {
        return (int) $items->sum('cart_quantity');
    }
}
