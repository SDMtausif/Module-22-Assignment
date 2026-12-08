@extends('layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
    <h1 class="h3">Order #{{ $order->id }}</h1>
    <div @class(['alert', 'alert-success' => $order->status === 'paid', 'alert-warning' => $order->status !== 'paid'])>
        Payment status: <strong>{{ ucfirst($order->status) }}</strong>
    </div>
    <p>
        Transaction ID: {{ $order->transaction_id }}<br>
        {{ $order->name }}, {{ $order->phone }}<br>
        {{ $order->address }}, {{ $order->city }}
    </p>
    <div class="table-responsive">
        <table class="table bg-white">
            <thead>
                <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>৳{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="h5 text-end">Total: ৳{{ number_format($order->total, 2) }}</p>
@endsection
