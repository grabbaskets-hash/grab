<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .wishlist-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .wishlist-item:hover {
            transform: translateY(-3px);
            box-shadow: 0px 6px 14px rgba(0, 0, 0, 0.08);
        }
        .product-img {
            width: 150px;
            height: 150px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #eee;
        }
        .heart-icon {
            color: #e74c3c;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <x-back-button />
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-heart-fill"></i> My Wishlist</a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('buyer.dashboard') }}" class="btn btn-light btn-sm"><i class="bi bi-house"></i> Dashboard</a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-cart"></i> Cart</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4"><i class="bi bi-heart-fill text-danger"></i> My Wishlist ({{ $wishlists->count() }} items)</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($wishlists->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-heart" style="font-size: 5rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">Your wishlist is empty</h4>
                        <p class="text-muted">Add items you love to keep track of them!</p>
                        <a href="{{ route('buyer.dashboard') }}" class="btn btn-primary">Continue Shopping</a>
                    </div>
                @else
                    <div class="row">
                        @foreach($wishlists as $wishlist)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="wishlist-item h-100">
                                    <div class="position-relative">
                                        @if($wishlist->product->image)
                                            <img src="{{ asset('storage/' . $wishlist->product->image) }}" 
                                                 alt="{{ $wishlist->product->name }}" 
                                                 class="product-img w-100 mb-3">
                                        @else
                                            <div class="product-img w-100 mb-3 d-flex align-items-center justify-content-center bg-light">
                                                <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                            </div>
                                        @endif
                                        
                                        <button class="btn btn-link position-absolute top-0 end-0 p-1 remove-wishlist" 
                                                data-product-id="{{ $wishlist->product->id }}">
                                            <i class="bi bi-heart-fill heart-icon"></i>
                                        </button>
                                    </div>
                                    
                                    <h5 class="fw-semibold mb-2">{{ $wishlist->product->name }}</h5>
                                    
                                    <div class="mb-2">
                                        <span class="badge bg-secondary">{{ $wishlist->product->category->name ?? 'N/A' }}</span>
                                        @if($wishlist->product->subcategory)
                                            <span class="badge bg-info">{{ $wishlist->product->subcategory->name }}</span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h4 class="text-primary fw-bold">₹{{ number_format($wishlist->product->price, 2) }}</h4>
                                        @if($wishlist->product->discount > 0)
                                            <small class="text-success">{{ $wishlist->product->discount }}% off</small>
                                        @endif
                                    </div>
                                    
                                    @if($wishlist->product->gift_option)
                                        <div class="mb-2">
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-gift"></i> Gift Option Available
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-success move-to-cart" 
                                                data-product-id="{{ $wishlist->product->id }}">
                                            <i class="bi bi-cart-plus"></i> Add to Cart
                                        </button>
                                        <a href="{{ route('product.details', $wishlist->product->id) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-eye"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Setup CSRF token for all AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Remove from wishlist
        document.querySelectorAll('.remove-wishlist').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                fetch('{{ route("wishlist.remove") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); // Refresh to update the page
                    } else {
                        alert(data.message || 'Failed to remove item');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred');
                });
            });
        });
        
        // Move to cart
        document.querySelectorAll('.move-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                fetch('{{ route("wishlist.moveToCart") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload(); // Refresh to update the page
                    } else {
                        alert(data.message || 'Failed to move item to cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred');
                });
            });
        });
    </script>
</body>
</html>