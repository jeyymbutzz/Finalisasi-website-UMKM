@extends('layouts.app')

@section('title', config('umkm.name') . ' - ' . config('umkm.field'))

@section('content')
{{-- HERO --}}
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge text-bg-light text-success mb-3">{{ config('umkm.field') }}</span>
                <h1 class="display-5 fw-bold">{{ config('umkm.name') }}</h1>
                <p class="lead mb-4">{{ config('umkm.tagline') }}</p>
                <a href="#katalog" class="btn btn-light btn-lg me-2">Lihat Katalog</a>
                <a href="#tentang" class="btn btn-outline-light btn-lg">Tentang Kami</a>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo {{ config('umkm.name') }}" class="img-fluid" style="max-width: 240px;">
            </div>
        </div>
    </div>
</section>

{{-- TENTANG USAHA --}}
<section id="tentang" class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-brand">Tentang Usaha Kami</h2>
        <p class="text-muted mb-0">Dikelola oleh {{ config('umkm.owner') }}</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-brand">Profil Usaha</h5>
                    <p class="card-text">{{ config('umkm.description') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-brand">Visi</h5>
                    <p class="card-text">{{ config('umkm.vision') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-brand">Misi</h5>
                    <ul class="ps-3 mb-0">
                        @foreach (config('umkm.missions') as $mission)
                            <li class="mb-1">{{ $mission }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG --}}
<section id="katalog" class="container py-4">
    <h2 class="fw-bold text-brand text-center mb-4">Katalog Produk</h2>

    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('home') }}#katalog"
           class="btn btn-sm {{ request('kategori') ? 'btn-outline-success' : 'btn-brand' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('home', ['kategori' => $category->slug]) }}#katalog"
               class="btn btn-sm {{ request('kategori') === $category->slug ? 'btn-brand' : 'btn-outline-success' }}">
                {{ $category->name }} ({{ $category->products_count }})
            </a>
        @endforeach
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @forelse ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Belum ada produk pada kategori ini.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</section>
@endsection