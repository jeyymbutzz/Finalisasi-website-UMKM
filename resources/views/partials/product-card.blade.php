<div class="col">
    <div class="card h-100 border-0 shadow-sm product-card">
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
        </a>
        <div class="card-body d-flex flex-column">
            <span class="badge text-bg-success align-self-start mb-2">{{ $product->category->name }}</span>
            <h5 class="card-title">
                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
            </h5>
            <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
            <div class="d-flex justify-content-between align-items-center">
                <strong class="text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-brand">Detail</a>
            </div>
        </div>
    </div>
</div>