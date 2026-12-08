@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <h1 class="h3">Shopping Cart</h1>
    @if ($items->isEmpty())
        <p>Your cart is empty. <a href="{{ route('products.index') }}">Browse products</a></p>
    @else
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <thead>
                    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>৳{{ number_format($item->product->price, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="form-control form-control-sm w-auto" aria-label="Quantity">
                                    <button class="btn btn-sm btn-outline-primary">Update</button>
                                </form>
                            </td>
                            <td>৳{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="text-end">
            <p class="h5">Total: ৳{{ number_format($total, 2) }}</p>
            <a href="{{ route('checkout.create') }}" class="btn btn-success">Proceed to Checkout</a>
        </div>
    @endif
@endsection
