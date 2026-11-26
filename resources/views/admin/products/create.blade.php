@extends('layouts.app')

@section('title', 'Tambah Produk - Admin')

@section('content')
<div class="container py-4" style="max-width: 760px;">
    <h1 class="h3 mb-3">Tambah Produk</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('admin.products._form')
            </form>
        </div>
    </div>
</div>
@endsection