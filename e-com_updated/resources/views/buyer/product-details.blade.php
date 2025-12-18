<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product->name }} | MyShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Playfair Display', serif;
      background: #f8f6f1;
      color: #2c2c2c;
    }

    /* Navbar */
    .navbar {
      background: #0a1a3f;
      padding: 0.8rem 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.6rem;
      color: #d4af37 !important;
      letter-spacing: 1px;
    }

    .navbar .nav-link {
      color: #fff !important;
      margin-left: 1rem;
      transition: 0.3s;
    }

    .navbar .nav-link:hover {
      color: #d4af37 !important;
    }

    /* Product section */
    .product-section {
      background: #fff;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
    }

    .product-image {
      border-radius: 16px;
      border: 3px solid #d4af37;
      max-height: 450px;
      object-fit: contain;
      background: #fffdf8;
      padding: 10px;
    }

    .product-title {
      font-size: 2.2rem;
      font-weight: 700;
      color: #0a1a3f;
    }

    .price {
      font-size: 2rem;
      font-weight: bold;
      color: #d4af37;
    }

    .old-price {
      text-decoration: line-through;
      color: #888;
      font-size: 1rem;
      margin-left: 10px;
    }

    .discount {
      color: #e91e63;
      font-weight: 600;
      margin-left: 8px;
    }

    /* Buttons */
    .btn-gold {
      background: #d4af37;
      color: #0a1a3f;
      font-weight: 600;
      border-radius: 50px;
      transition: 0.3s;
      border: none;
    }

    .btn-gold:hover {
      background: #b5942a;
      color: #fff;
    }

    .btn-dark {
      background: #0a1a3f;
      border-radius: 50px;
    }

    .btn-dark:hover {
      background: #142b6f;
    }

    /* Tabs */
    .nav-pills .nav-link {
      border-radius: 50px;
      font-weight: 600;
      color: #0a1a3f;
    }

    .nav-pills .nav-link.active {
      background: #d4af37;
      color: #fff;
    }

    /* Reviews */
    .review-card {
      background: rgba(255, 255, 255, 0.8);
      border-radius: 16px;
      padding: 1rem;
      backdrop-filter: blur(6px);
      border: 1px solid #eee;
    }

    .review-user {
      font-weight: 600;
      color: #0a1a3f;
    }

    .review-stars i {
      color: #d4af37;
    }

    /* Other products */
    .other-products .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s;
    }

    .other-products .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .other-products h6 {
      font-weight: 600;
      color: #0a1a3f;
    }
  </style>
</head>

<body>
  <x-back-button />
  
  <!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm bg-white py-3">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand fw-bold text-dark fs-4" href="{{ url('/') }}">
      <i class="bi bi-gem-fill text-warning me-2"></i> MyShop
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links & Search -->
    <div class="collapse navbar-collapse" id="navbarNav">
      
      <!-- Search bar -->
      <form class="d-flex mx-auto w-50 position-relative">
        <input class="form-control rounded-pill border-2 border-secondary px-4 py-2 shadow-sm" 
               type="search" placeholder="Search luxury products..." aria-label="Search">
        <button class="btn btn-warning rounded-pill px-4 position-absolute end-0 me-1" type="submit">
          Search
        </button>
      </form>

      <!-- Navbar items -->
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item mx-2">
          <a class="nav-link d-flex align-items-center text-dark fw-medium" href="{{ url('/cart') }}">
            <i class="bi bi-cart3 me-1 fs-5"></i> Cart
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link d-flex align-items-center text-dark fw-medium" href="{{ url('/wishlist') }}">
            <i class="bi bi-heart me-1 fs-5"></i> Wishlist
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link d-flex align-items-center text-dark fw-medium" href="{{ url('/profile') }}">
            <i class="bi bi-person-circle me-1 fs-5"></i> Profile
          </a>
        </li>
        <!-- Optional: Login / Logout button -->
        <li class="nav-item mx-2">
          <a class="btn btn-outline-warning fw-bold px-3" href="{{ url('/login') }}">Login</a>
        </li>
      </ul>

    </div>
  </div>
</nav>


  <!-- Product Section -->
  <div class="container py-5">
    <div class="row g-4 product-section">
      <!-- Image -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('storage/' . $product->image) }}" class="product-image img-fluid" alt="{{ $product->name }}">
      </div>

      <!-- Details -->
      <div class="col-lg-6">
        <h1 class="product-title">{{ $product->name }}</h1>
        <p class="mb-3">
          <span class="badge bg-dark">{{ optional($product->category)->name }}</span>
          <span class="badge bg-secondary">{{ optional($product->subcategory)->name }}</span>
          <span class="badge bg-success">Stock: {{ $product->stock }}</span>
        </p>

        <p class="price">
          ₹{{ number_format($product->price, 2) }}
          @if($product->discount > 0)
            <span class="old-price">₹{{ number_format($product->original_price, 2) }}</span>
            <span class="discount">{{ $product->discount }}% off</span>
          @endif
        </p>
        <p class="text-muted">Delivery: {{ $product->delivery_charge ? '₹' . number_format($product->delivery_charge, 2) : 'Free' }}</p>

        <!-- Add to Cart -->
        <form method="POST" action="{{ route('cart.add') }}">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <div class="d-flex align-items-center mb-3">
            <button type="button" class="btn btn-dark rounded-circle"
              onclick="var q=document.getElementById('cartQty');if(q.value>1)q.value--">-</button>
            <input type="number" id="cartQty" name="quantity" value="1" min="1" max="{{ $product->stock }}"
              class="form-control mx-2 text-center rounded-pill" style="max-width:80px;">
            <button type="button" class="btn btn-dark rounded-circle"
              onclick="var q=document.getElementById('cartQty');if(q.value<{{ $product->stock }})q.value++">+</button>
          </div>
          <div class="d-flex gap-2">
      <button type="submit" class="btn btn-gold flex-fill"><i class="bi bi-cart-fill"></i> Add to Cart</button>
      <form method="POST" action="{{ route('wishlist.toggle') }}" class="flex-fill" id="wishlist-form">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button type="submit" class="btn btn-outline-dark w-100" id="wishlist-btn">
          <i class="bi bi-heart{{ $product->isWishlistedBy(auth()->user()) ? '-fill text-danger' : '' }}"></i> Wishlist
        </button>
      </form>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills mt-5 justify-content-center" id="productTabs">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#description">Description</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#store-info">Store Info</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#reviews">Reviews</button></li>
    </ul>

    <div class="tab-content mt-3">
      <div class="tab-pane fade show active" id="description">
        <p>{{ $product->description ?? 'No description available.' }}</p>
      </div>
       <div class="tab-pane fade" id="store-info">
        @if($seller)
          <h4>{{ $seller->store_name ?? 'N/A' }}</h4>
          <p><strong>Shop_Name:</strong> {{ $seller->store_name ?? 'N/A' }}</p>
          <p><strong>Address:</strong> {{ $seller->store_address ?? 'N/A' }}</p>
          <p><strong>Contact:</strong> {{ $seller->store_contact ?? 'N/A' }}</p>
          <a href="{{ route('store.products', $seller->id) }}" class="btn btn-outline-dark">View Store Products</a>
        @else
          <div class="alert alert-warning mb-0">Seller information not available.</div>
        @endif
            </div>
      <div class="tab-pane fade" id="reviews">
        <!-- Review form -->
        @auth
        <form method="POST" action="{{ route('product.addReview', $product->id) }}" class="mb-4 p-3 rounded review-card">
          @csrf
          <label class="form-label fw-bold">Your Rating</label>
          <div class="rating-stars mb-2 d-flex gap-1">
            @for($i = 5; $i >= 1; $i--)
              <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}">
              <label for="star{{ $i }}" style="cursor:pointer; font-size:1.5rem;">★</label>
            @endfor
          </div>
          <textarea name="comment" class="form-control mb-3 rounded" rows="3" placeholder="Share your experience..."></textarea>
          <button class="btn btn-gold px-4"><i class="bi bi-send"></i> Submit Review</button>
        </form>
        @endauth

        <h5 class="fw-bold mb-3">Customer Reviews</h5>
        @if($reviews->count())
          @foreach($reviews as $review)
            <div class="review-card mb-3 p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="review-user">{{ $review->user->name }}</span>
                <div class="review-stars">
                  @for($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                  @endfor
                </div>
              </div>
              <p class="mb-0">{{ $review->comment }}</p>
              <small class="text-muted">{{ $review->created_at->format('M j, Y') }}</small>
            </div>
          @endforeach
        @else
          <p class="text-muted">No reviews yet. Be the first to share your thoughts!</p>
        @endif
      </div>
    </div>

    <!-- Other Products -->
    <div class="other-products mt-5">
      <h4 class="mb-3 text-dark">Other Products from this Store</h4>
      <div class="row g-3">
        @forelse($otherProducts as $op)
          <div class="col-6 col-md-3">
            <a href="{{ route('product.details', $op->id) }}" class="card h-100 text-decoration-none text-dark">
              <img src="{{ asset('storage/' . $op->image) }}" class="card-img-top" alt="{{ $op->name }}">
              <div class="card-body text-center">
                <h6>{{ $op->name }}</h6>
                <div class="text-gold fw-bold">₹{{ number_format($op->price, 2) }}</div>
              </div>
            </a>
          </div>
        @empty
          <p>No other products.</p>
        @endforelse
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
