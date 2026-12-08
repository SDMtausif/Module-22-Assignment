<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.create', [
            'items' => $items,
            'total' => $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity),
        ]);
    }

    public function store(Request $request, SslCommerzService $sslCommerz): RedirectResponse
    {
        $shipping = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
        ]);

        $items = $request->user()->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($request, $shipping, $items) {
            $order = $request->user()->orders()->create([
                ...$shipping,
                'transaction_id' => 'TXN'.Str::upper(Str::random(16)),
                'total' => $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity),
            ]);

            $order->items()->createMany($items->map(fn (CartItem $item) => [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ])->all());

            return $order;
        });

        try {
            return redirect()->away($sslCommerz->createSession($order));
        } catch (Throwable $exception) {
            report($exception);
            $order->update(['status' => 'failed']);

            return back()->withInput()->with('error', 'Could not connect to the payment gateway. Please try again.');
        }
    }
}
