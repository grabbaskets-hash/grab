@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Product Images by Seller/Category/Subcategory</h2>
    <form method="GET" class="mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="number" name="seller_id" class="form-control" placeholder="Seller ID" value="{{ request('seller_id') }}">
            </div>
            <div class="col-md-3">
                <input type="number" name="category_id" class="form-control" placeholder="Category ID" value="{{ request('category_id') }}">
            </div>
            <div class="col-md-3">
                <input type="number" name="subcategory_id" class="form-control" placeholder="Subcategory ID" value="{{ request('subcategory_id') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>
    @if($products->isEmpty())
        <div class="alert alert-info">No products found for the given filter.</div>
    @else
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($products as $product)
        <div class="col">
            <div class="card h-100">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;">No Image</div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">ID: {{ $product->id }}</p>
                    <p class="card-text">Seller: {{ $product->seller_id }}</p>
                    <p class="card-text">Category: {{ $product->category_id }}</p>
                    <p class="card-text">Subcategory: {{ $product->subcategory_id }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
