@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <h1 class="h3">Order History</h1>
    <div class="table-responsive">
        <table class="table bg-white">
            <thead>
                <tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>৳{{ number_format($order->total, 2) }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td><a href="{{ route('orders.show', $order) }}">View Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">You have no orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endsection
