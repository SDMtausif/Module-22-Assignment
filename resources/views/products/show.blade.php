@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="row g-4">
        <div class="col-md-5">
            <img src="{{ asset($product->image) }}" class="img-fluid rounded border" alt="{{ $product->name }}">
        </div>
        <div class="col-md-7">
            <h1 class="h3">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->brand->name }} &middot; {{ $product->category->name }}</p>
            <p class="h4">৳{{ number_format($product->price, 2) }}</p>
            <p>{{ $product->description }}</p>

            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <button class="btn btn-primary">Add to Cart</button>
                </form>
                <form method="POST" action="{{ route('wishlist.store', $product) }}">
                    @csrf
                    <button class="btn btn-outline-secondary">Add to Wishlist</button>
                </form>
            </div>
        </div>
    </div>
@endsection
