@extends('layouts.app')

@section('content')
    <div id="hero" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
            @foreach ($sliders as $slider)
                <div @class(['carousel-item', 'active' => $loop->first])>
                    <img src="{{ asset($slider->image) }}" class="d-block w-100" alt="{{ $slider->title }}">
                    <div class="carousel-caption">
                        <h2>{{ $slider->title }}</h2>
                        <p>{{ $slider->subtitle }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#hero" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hero" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span>
        </button>
    </div>

    @foreach (['Brands' => ['brand', $brands], 'Categories' => ['category', $categories]] as $heading => [$filter, $list])
        <h2 class="h4">{{ $heading }}</h2>
        <div class="row g-3 mb-4">
            @foreach ($list as $item)
                <div class="col-4 col-md-2">
                    <a href="{{ route('products.index', [$filter => $item->slug]) }}" class="card text-center text-decoration-none">
                        <img src="{{ asset($item->image) }}" class="card-img-top" alt="">
                        <span class="py-2">{{ $item->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    @endforeach

    @foreach (['Latest Products' => $latestProducts, 'Featured Products' => $featuredProducts] as $heading => $products)
        <h2 class="h4">{{ $heading }}</h2>
        <div class="row g-3 mb-4">
            @foreach ($products as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    @endforeach
@endsection
