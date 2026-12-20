<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Support\FnbCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = FnbCart::items($request);
        $categories = MenuItem::query()->where('is_available', true)
            ->orderBy('category')->orderBy('name')->get();
        $cartQuantities = $cartItems->pluck('cart_quantity', 'id');
        $categories->each(fn (MenuItem $item) => $item->cart_quantity = (int) ($cartQuantities[$item->id] ?? 0));

        return view('menu.index', [
            'categories' => $categories->groupBy('category'),
            'cartItems' => $cartItems,
            'cartQuantity' => FnbCart::quantity($cartItems),
            'cartSubtotal' => FnbCart::subtotal($cartItems),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', Rule::exists('menu_items', 'id')->where('is_available', true)],
            'quantity' => ['required', 'integer', 'between:1,20'],
        ]);
        $cart = $request->session()->get(FnbCart::SESSION_KEY, []);
        $itemId = (int) $data['menu_item_id'];
        $cart[$itemId] = min(20, (int) ($cart[$itemId] ?? 0) + (int) $data['quantity']);
        $request->session()->put(FnbCart::SESSION_KEY, $cart);

        return redirect()->route('menu.index')->with('status', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function remove(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $cart = $request->session()->get(FnbCart::SESSION_KEY, []);
        unset($cart[$menuItem->id]);
        $request->session()->put(FnbCart::SESSION_KEY, $cart);

        return redirect()->route('menu.index')->with('status', 'Menu dihapus dari keranjang.');
    }

    public function adjust(Request $request): JsonResponse
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', Rule::exists('menu_items', 'id')->where('is_available', true)],
            'delta' => ['required', 'integer', Rule::in([-1, 1])],
        ]);
        $itemId = (int) $data['menu_item_id'];
        $cart = $request->session()->get(FnbCart::SESSION_KEY, []);
        $quantity = max(0, min(20, (int) ($cart[$itemId] ?? 0) + (int) $data['delta']));
        if ($quantity === 0) {
            unset($cart[$itemId]);
        } else {
            $cart[$itemId] = $quantity;
        }
        $request->session()->put(FnbCart::SESSION_KEY, $cart);

        $items = FnbCart::items($request);
        $item = $items->firstWhere('id', $itemId);

        return response()->json([
            'menu_item_id' => $itemId,
            'quantity' => $quantity,
            'line_subtotal' => $item?->cart_subtotal ?? 0,
            'fnb_subtotal' => FnbCart::subtotal($items),
            'item_count' => FnbCart::quantity($items),
        ]);
    }
}
