<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100">
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
        </a>
        <div class="card-body d-flex flex-column">
            <h3 class="h6">{{ $product->name }}</h3>
            <p class="small text-muted">{{ Str::limit($product->description, 60) }}</p>
            <p class="fw-bold mt-auto">৳{{ number_format($product->price, 2) }}</p>
            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">View Details</a>
        </div>
    </div>
</div>
