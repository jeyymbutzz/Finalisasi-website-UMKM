<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('umkm.name'))</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand: #166534; --brand-light: #16a34a; }
        .btn-brand { background: var(--brand-light); border-color: var(--brand-light); color: #fff; }
        .btn-brand:hover { background: var(--brand); border-color: var(--brand); color: #fff; }
        .text-brand { color: var(--brand) !important; }
        .hero { background: linear-gradient(135deg, #14532d, #16a34a); color: #fff; }
        .product-card { transition: transform .15s ease; }
        .product-card:hover { transform: translateY(-4px); }
        .product-card img, .detail-img { aspect-ratio: 4 / 3; object-fit: cover; width: 100%; }
        .thumb { width: 64px; height: 48px; object-fit: cover; border-radius: .375rem; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo {{ config('umkm.name') }}" width="36" height="36">
            <span class="fw-semibold">{{ config('umkm.name') }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#katalog">Katalog</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @include('partials.alerts')
    @yield('content')
</main>

<footer class="bg-dark text-light mt-5 py-4">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6 d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo {{ config('umkm.name') }}" width="48" height="48">
                <div>
                    <div class="fw-semibold">{{ config('umkm.name') }}</div>
                    <small class="text-secondary">{{ config('umkm.field') }}</small>
                </div>
            </div>
            <div class="col-md-6 text-md-end small">
                <div>{{ config('umkm.address') }}</div>
                <div>{{ config('umkm.email') }} &middot; {{ config('umkm.phone') }}</div>
                <div class="text-secondary mt-1">&copy; {{ date('Y') }} {{ config('umkm.name') }}. Pemilik: {{ config('umkm.owner') }}.</div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>