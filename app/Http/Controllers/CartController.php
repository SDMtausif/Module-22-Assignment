<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()->cartItems()->with('product')->get();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $item = $request->user()->cartItems()->firstOrNew(['product_id' => $product->id], ['quantity' => 0]);
        $item->quantity = min($item->quantity + 1, 99);
        $item->save();

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->update($request->validate(['quantity' => 'required|integer|min:1|max:99']));

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return back()->with('success', 'Product removed from cart.');
    }
}
