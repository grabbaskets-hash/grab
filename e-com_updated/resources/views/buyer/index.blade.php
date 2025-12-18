<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buyer Dashboard - Shop Now</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: #007bff !important; }
        .dashboard-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 40px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0, 123, 255, 0.3);
        }
        .product-card {
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: white;
            border: none;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.12);
        }
        .product-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
        }
        .discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff4757;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }
        .gift-badge {
            background: #ffa726;
            color: white;
            font-size: 0.8rem;
        }
        .quick-stats {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <x-back-button />
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-shop"></i> grabbasket
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('buyer.dashboard') }}">
                            <i class="bi bi-house"></i> Shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart"></i> Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('wishlist.index') }}">
                            <i class="bi bi-heart"></i> Wishlist
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.track') }}">
                            <i class="bi bi-truck"></i> Orders
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <x-notification-bell />
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> 
                            @php
                                $user = Auth::user();
                                $gender = $user->sex ?? 'other';
                                echo match($gender) {
                                    'male' => 'Mr. ' . $user->name,
                                    'female' => 'Ms. ' . $user->name,
                                    default => $user->name
                                };
                            @endphp
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('notifications.index') }}">Notifications</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            @php
                $user = Auth::user();
                $gender = $user->sex ?? 'other';
                $greeting = match($gender) {
                    'male' => "Welcome back, Mr. {$user->name}!",
                    'female' => "Welcome back, Ms. {$user->name}!",
                    default => "Welcome back, {$user->name}!"
                };
            @endphp
            <h2>{{ $greeting }}</h2>
            <p class="mb-0">Discover amazing products and great deals!</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="p-3">
                        <i class="bi bi-bag-check display-6 text-primary"></i>
                        <h5 class="mt-2">{{ Auth::user()->buyerOrders()->count() }}</h5>
                        <small class="text-muted">Total Orders</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <i class="bi bi-heart-fill display-6 text-danger"></i>
                        <h5 class="mt-2">{{ Auth::user()->wishlists()->count() }}</h5>
                        <small class="text-muted">Wishlist Items</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <i class="bi bi-cart-fill display-6 text-success"></i>
                        <h5 class="mt-2">{{ Auth::user()->cartItems()->count() }}</h5>
                        <small class="text-muted">Cart Items</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <i class="bi bi-bell-fill display-6 text-warning"></i>
                        <h5 class="mt-2">{{ Auth::user()->notifications()->whereNull('read_at')->count() }}</h5>
                        <small class="text-muted">Unread Notifications</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="mb-4">
            <h4 class="mb-3"><i class="bi bi-grid-3x3-gap"></i> Browse by Categories</h4>
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-md-2 col-sm-4 col-6 mb-3">
                        <a href="{{ route('buyer.productsByCategory', $category->id) }}" 
                           class="btn btn-outline-primary w-100 py-3 text-center">
                            <i class="bi bi-tag d-block mb-2"></i>
                            {{ $category->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Latest Products -->
        <h4 class="mb-3"><i class="bi bi-star"></i> Latest Products</h4>
        <div class="row">
            @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="product-card position-relative">
                        @if($product->discount > 0)
                            <span class="discount-badge">{{ $product->discount }}% OFF</span>
                        @endif
                        
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="product-img">
                        @else
                            <div class="product-img d-flex align-items-center justify-content-center bg-light">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0 flex-grow-1">{{ $product->name }}</h6>
                                <x-wishlist-heart :product="$product" />
                            </div>
                            
                            <p class="text-muted small mb-2">{{ Str::limit($product->description, 60) }}</p>
                            
                            <div class="mb-2">
                                @if($product->gift_option)
                                    <span class="badge gift-badge me-1">
                                        <i class="bi bi-gift"></i> Gift Option
                                    </span>
                                @endif
                                @if($product->delivery_charge == 0)
                                    <span class="badge bg-success">Free Delivery</span>
                                @endif
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="price-tag">₹{{ number_format($product->price, 2) }}</span>
                                    @if($product->delivery_charge > 0)
                                        <small class="text-muted d-block">+ ₹{{ $product->delivery_charge }} delivery</small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mt-3 d-grid gap-2">
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                                <a href="{{ route('product.details', $product->id) }}" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
