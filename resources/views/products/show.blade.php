@extends('layouts.app')

@section('title', $product->name . ' - ' . config('umkm.name'))

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('home', ['kategori' => $product->category->slug]) }}#katalog">{{ $product->category->name }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="detail-img rounded shadow-sm">
        </div>
        <div class="col-md-6">
            <span class="badge text-bg-success mb-2">{{ $product->category->name }}</span>
            <h1 class="h2 fw-bold">{{ $product->name }}</h1>
            <p class="fs-3 text-brand fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            @if ($product->stock > 0)
                <span class="badge text-bg-primary mb-3">Stok tersedia: {{ $product->stock }}</span>
            @else
                <span class="badge text-bg-danger mb-3">Stok habis</span>
            @endif

            <p>{!! nl2br(e($product->description)) !!}</p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-brand"
                   href="https://wa.me/{{ config('umkm.whatsapp') }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name) }}"
                   target="_blank" rel="noopener">Pesan via WhatsApp</a>
                <a href="{{ route('home') }}#katalog" class="btn btn-outline-secondary">Kembali ke Katalog</a>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="h4 fw-bold text-brand mt-5 mb-3">Produk Terkait</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($related as $item)
                @include('partials.product-card', ['product' => $item])
            @endforeach
        </div>
    @endif
</div>
@endsection