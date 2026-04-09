@extends('layouts.app')

@section('title', 'Product List')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-5 gap-3">
    <h1 class="page-title mb-0">Products</h1>
    <a href="{{ route('products.create') }}" class="btn btn-custom-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-container">
    <!-- Floating Pill Header -->
    <div class="floating-header rounded-pill shadow-sm d-none d-md-flex row px-4 align-items-center mx-0 text-uppercase">
        <div class="col-4 col-lg-3">NAME</div>
        <div class="col-3 col-lg-3">PRICE</div>
        <div class="col-3 col-lg-3">CATEGORY</div>
        <div class="col-2 col-lg-3 text-end">ACTION</div>
    </div>

    <!-- Table Body / Rows -->
    <div class="d-flex flex-column gap-3">
        @forelse($products as $product)
            <div class="content-row rounded-3 shadow-sm d-flex flex-column flex-md-row px-4 text-start mx-0 row">
                <!-- Name -->
                <div class="col-12 col-md-4 col-lg-3 mb-2 mb-md-0 fw-semibold text-dark d-flex align-items-center gap-3">
                    <div class="bg-light rounded p-2 text-muted d-none d-lg-block">
                        <i class="bi bi-box"></i>
                    </div>
                    <span>{{ $product->name }}</span>
                </div>
                
                <!-- Price -->
                <div class="col-12 col-md-3 col-lg-3 mb-2 mb-md-0 text-muted fw-medium">
                    <span class="d-md-none fw-bold small text-uppercase me-2">Price:</span>
                    ₱{{ number_format($product->price, 2) }}
                </div>
                
                <!-- Category -->
                <div class="col-12 col-md-3 col-lg-3 mb-3 mb-md-0">
                    <span class="d-md-none fw-bold small text-uppercase text-muted me-2">Category:</span>
                    <span class="badge" style="background-color: {{ $product->category->cat_color ?? '#e2e8f0' }}; color: {{ in_array(strtolower($product->category->cat_color ?? ''), ['black', '#000000', '#000']) ? 'white' : '#1e293b' }}; border: 1px solid rgba(0,0,0,0.1);">
                        {{ $product->category->cat_name }}
                    </span>
                </div>
                
                <!-- Actions -->
                <div class="col-12 col-md-2 col-lg-3 text-md-end d-flex gap-2 justify-content-md-end">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-action shadow-none" title="Edit">
                        <i class="bi bi-pen"></i>
                        <span class="d-none d-xl-inline ms-1">Edit</span>
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="m-0 p-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger-action shadow-none" onclick="return confirm('Delete this product permanently?')" title="Delete">
                            <i class="bi bi-trash3"></i>
                            <span class="d-none d-xl-inline ms-1">Delete</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted bg-white rounded-3 shadow-sm border">
                <i class="bi bi-inbox fs-1 opacity-50 mb-3 d-block"></i>
                <h5 class="fw-semibold">No products found</h5>
                <p class="mb-4">Get started by creating your first product.</p>
                <a href="{{ route('products.create') }}" class="btn btn-custom-primary rounded-pill">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection