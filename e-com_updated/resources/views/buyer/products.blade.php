<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'grabbasket') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Navbar */
        .navbar-brand i {
            margin-right: 5px;
        }

        /* Sidebar Filters */
        .filter-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .filter-card h5 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Product Cards */
        .product-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .price {
            font-size: 1.2rem;
            font-weight: 600;
            color: #d32f2f;
        }

        .old-price {
            text-decoration: line-through;
            color: #888;
            margin-left: 10px;
            font-size: 0.9rem;
        }

        .rating {
            background: #388e3c;
            color: #fff;
            font-size: 0.75rem;
            padding: 2px 6px;
            border-radius: 4px;
        }

        /* Search */
        .search-bar input {
            border-radius: 50px 0 0 50px;
        }

        .search-bar button {
            border-radius: 0 50px 50px 0;
            background-color: #ffb800;
            border: none;
        }

        .search-bar button:hover {
            background-color: #e6a600;
        }

        /* Footer */
        footer {
            background-color: #343a40;
        }
    </style>
</head>

<body>
    <x-back-button />

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-bag"></i> grabbasket</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('buyer.dashboard') }}">Shop</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}"><i class="bi bi-cart"></i>
                                Cart</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('seller.dashboard') }}">Seller</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-person"></i>
                                Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container my-4">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-card">
                    <h5>Filters</h5>
                    <form method="GET">
                        <div class="mb-3">
                            <label>Min Price</label>
                            <input type="number" step="0.01" name="price_min" class="form-control"
                                value="{{ $filters['price_min'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label>Max Price</label>
                            <input type="number" step="0.01" name="price_max" class="form-control"
                                value="{{ $filters['price_max'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label>Min Discount (%)</label>
                            <input type="number" min="0" name="discount_min" class="form-control"
                                value="{{ $filters['discount_min'] ?? '' }}">
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" name="free_delivery" value="1" {{ !empty($filters['free_delivery']) ? 'checked' : '' }}>
                            <label class="form-check-label">Free Delivery</label>
                        </div>
                        <button class="btn btn-primary w-100 mb-2">Apply Filters</button>
                        <a href="{{ url()->current() }}" class="btn btn-danger w-100">Clear</a>
                    </form>
                </div>
            </div>

            <!-- Product Listing -->
            <div class="col-lg-9">

                <!-- Gender-Based Product Suggestions -->
                @php
                    $user = Auth::user();
                    $suggested = collect();
                    if ($user && isset($user->sex)) {
                        $sex = strtolower($user->sex);
                        $suggested = $products->filter(function($prod) use ($sex) {
                            $cat = strtolower(optional($prod->category)->name ?? '');
                            if ($sex === 'female') {
                                return str_contains($cat, 'women') || str_contains($cat, 'beauty') || str_contains($cat, 'fashion');
                            } elseif ($sex === 'male') {
                                return str_contains($cat, 'men') || str_contains($cat, 'electronics') || str_contains($cat, 'sports');
                            }
                            return true;
                        })->take(6);
                    }
                @endphp
                @if($user && $suggested->count())
                <div class="mb-4">
                    <h4 class="fw-bold mb-3 text-primary"><i class="bi bi-stars"></i> Recommended for You</h4>
                    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-3 g-3">
                        @foreach($suggested as $product)
                        <div class="col">
                            <div class="card h-100 product-card position-relative">
                                <!-- Wishlist Heart Button -->
                                <form method="POST" action="{{ route('wishlist.toggle') }}" class="position-absolute top-0 end-0 m-2" style="z-index:2;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-link p-0 border-0 bg-transparent">
                                        <i class="bi bi-heart{{ $product->isWishlistedBy(auth()->user()) ? '-fill text-danger' : '' }} fs-4"></i>
                                    </button>
                                </form>
                                <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark d-block w-100 h-100" style="z-index:1;">
                                    <div class="flex-shrink-0 w-100 h-50 rounded-lg overflow-hidden border">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100 object-cover">
                                        @else
                                            <div class="w-100 h-100 bg-gray-200"></div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <span class="block fw-bold fs-6">{{ $product->name }}</span>
                                        <div class="price mt-1">
                                            ₹{{ number_format($product->discount > 0 ? $product->price * (1 - $product->discount / 100) : $product->price, 2) }}
                                            @if($product->discount > 0)
                                                <span class="old-price text-muted">₹{{ number_format($product->price, 2) }}</span>
                                                <span class="badge bg-success ms-2">{{ $product->discount }}% off</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                                <div class="mt-2 ms-2">
                                    @auth
                                        <form method="POST" action="{{ route('cart.add') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit" class="btn btn-warning btn-sm">Add to Cart</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login to add</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Search & Sort -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <form method="GET" action="{{ url()->current() }}" class="search-bar d-flex me-2 mb-2"
                        style="width: 60%;">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..."
                            class="form-control px-3 py-2">
                        <button type="submit" class="btn btn-warning ms-2"><i class="bi bi-search"></i></button>
                    </form>

                    <form method="GET" class="d-flex align-items-center mb-2">
                        <label class="me-2 mb-0">Sort by:</label>
                        <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
                            <option value="" {{ ($filters['sort'] ?? '') === '' ? 'selected' : '' }}>Relevance</option>
                            <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest
                            </option>
                            <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>
                                Price: Low to High</option>
                            <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>
                                Price: High to Low</option>
                        </select>
                    </form>
                </div>

                <!-- Product Cards -->
                @forelse($products as $product)
                    <div class="product-card position-relative mb-3">
                        <!-- Wishlist Heart Button -->
                        <form method="POST" action="{{ route('wishlist.toggle') }}" class="position-absolute top-0 end-0 m-2" style="z-index:2;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-link p-0 border-0 bg-transparent">
                                <i class="bi bi-heart{{ $product->isWishlistedBy(auth()->user()) ? '-fill text-danger' : '' }} fs-4"></i>
                            </button>
                        </form>
                        <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark d-block w-100 h-100" style="z-index:1;">
                            <!-- Product Image -->
                            <div class="flex-shrink-0 w-32 h-50 rounded-lg overflow-hidden border">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-200"></div>
                                @endif
                            </div>

                            <!-- Product Info -->
                            <div class="flex-grow-1 ms-3">
                                <span class="block fw-bold fs-5">{{ $product->name }}</span>

                                <p class="text-muted small mt-1 line-clamp-3">
                                    {{ $product->description }}
                                </p>

                                <div class="price mt-1">
                                    ₹{{ number_format($product->discount > 0 ? $product->price * (1 - $product->discount / 100) : $product->price, 2) }}
                                    @if($product->discount > 0)
                                        <span class="old-price text-muted">₹{{ number_format($product->price, 2) }}</span>
                                        <span class="badge bg-success ms-2">{{ $product->discount }}% off</span>
                                    @endif
                                </div>

                                <!-- Add to Cart Button -->
                                <div class="mt-2">
                                    @auth
                                        <form method="POST" action="{{ route('cart.add') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit" class="btn btn-warning btn-sm">Add to Cart</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login to add</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="alert alert-warning">No products found.</div>
                @endforelse

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center py-3 mt-5">
        <p>&copy; 2025 grabbasket. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>