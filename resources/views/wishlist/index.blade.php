@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
    <h1 class="h3">My Wishlist</h1>
    <ul class="list-group">
        @forelse ($wishlists as $wishlist)
            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <a href="{{ route('products.show', $wishlist->product) }}">{{ $wishlist->product->name }}</a>
                <div class="d-flex gap-2 align-items-center">
                    <span>৳{{ number_format($wishlist->product->price, 2) }}</span>
                    <form method="POST" action="{{ route('cart.store', $wishlist->product) }}">
                        @csrf
                        <button class="btn btn-sm btn-primary">Add to Cart</button>
                    </form>
                    <form method="POST" action="{{ route('wishlist.destroy', $wishlist) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="list-group-item">Your wishlist is empty.</li>
        @endforelse
    </ul>
@endsection
