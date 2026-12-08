@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h1 class="h3">Products</h1>

    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="brand" class="form-select" aria-label="Brand">
                <option value="">All Brands</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select" aria-label="Category">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-link">Reset</a>
        </div>
    </form>

    <div class="row g-3 mb-4">
        @forelse ($products as $product)
            @include('partials.product-card')
        @empty
            <p>No products found.</p>
        @endforelse
    </div>

    {{ $products->links() }}
@endsection
