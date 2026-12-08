<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function success(Request $request, SslCommerzService $sslCommerz): RedirectResponse
    {
        $order = $this->findOrder($request);

        if ($order->status !== 'paid' && $sslCommerz->isValidPayment($order, (string) $request->input('val_id'))) {
            $order->update(['status' => 'paid']);
            $order->user->cartItems()->whereIn('product_id', $order->items()->pluck('product_id'))->delete();
        }

        return redirect()->route('orders.show', $order);
    }

    public function fail(Request $request): RedirectResponse
    {
        return $this->close($request, 'failed');
    }

    public function cancel(Request $request): RedirectResponse
    {
        return $this->close($request, 'cancelled');
    }

    private function close(Request $request, string $status): RedirectResponse
    {
        $order = $this->findOrder($request);

        if ($order->status === 'pending') {
            $order->update(['status' => $status]);
        }

        return redirect()->route('orders.show', $order);
    }

    private function findOrder(Request $request): Order
    {
        return Order::where('transaction_id', $request->input('tran_id'))->firstOrFail();
    }
}
