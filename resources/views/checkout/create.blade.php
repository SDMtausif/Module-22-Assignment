@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1 class="h3">Checkout</h1>
    <div class="row g-4">
        <div class="col-md-7">
            <form method="POST" action="{{ route('checkout.store') }}" class="card card-body">
                @csrf
                @foreach (['name' => 'Full Name', 'phone' => 'Phone', 'address' => 'Address', 'city' => 'City'] as $field => $label)
                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" class="form-control mb-3" required>
                @endforeach
                <button class="btn btn-success">Pay with SSLCommerz</button>
            </form>
        </div>
        <div class="col-md-5">
            <ul class="list-group">
                @foreach ($items as $item)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                        <span>৳{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Total</span><span>৳{{ number_format($total, 2) }}</span>
                </li>
            </ul>
        </div>
    </div>
@endsection
