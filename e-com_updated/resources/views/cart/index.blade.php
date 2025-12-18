<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    /* Navbar */
    .navbar {
      padding: 0.8rem 1rem;
    }

    .navbar-brand {
      font-size: 1.4rem;
      letter-spacing: 1px;
    }

    /* Product Image */
    .product-img {
      width: 150px;
      height: 150px;
      border-radius: 12px;
      object-fit: cover;
      margin-right: 20px;
      border: 1px solid #eee;
    }

    /* Cart Items */
    .cart-item {
      background: white;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cart-item:hover {
      transform: translateY(-3px);
      box-shadow: 0px 6px 14px rgba(0, 0, 0, 0.08);
    }

    /* Cart Summary */
    .cart-summary {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 90px;
    }

    .cart-summary h5 {
      font-weight: 600;
    }

    .cart-summary strong.text-danger {
      font-size: 1.3rem;
    }

    .btn-lg {
      padding: 0.8rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .product-img {
        width: 100px;
        height: 100px;
      }

      .cart-item {
        flex-direction: column;
        align-items: flex-start !important;
      }

      .cart-item .text-end {
        margin-top: 10px;
        width: 100%;
      }

    }
  </style>
</head>

<body>
  <x-back-button />
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-bag-check-fill"></i> E-Shop</a>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('buyer.dashboard') }}" class="btn btn-light btn-sm"><i class="bi bi-house"></i> Dashboard</a>
        @if($items->count())
          <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Clear</button>
          </form>
        @endif
        <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm "
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
            class="bi bi-box-arrow-right"></i> Logout</a>
      </div>

      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
      </form>
    </div>
  </nav>

  <!-- Cart Section -->
  <div class="container mt-4">
    <div class="row">
      <!-- Cart Items -->
      <div class="col-lg-8">
        <h3 class="mb-4"><i class="bi bi-cart-check-fill text-primary"></i> My Shopping Cart</h3>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(!$items->count())
          <p class="text-muted">Your cart is empty.</p>
        @else
          @foreach($items as $item)
            <div class="cart-item d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                @if(optional($item->product)->image)
                  <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}"
                    class="product-img">
                @endif

                <div>
                  <h5 class="fw-semibold mb-2">{{ optional($item->product)->name ?? 'Product' }}</h5>
                  <p class="text-muted mb-2">
                    Price: <strong>₹{{ number_format($item->price, 2) }}</strong> |
                    Discount: <strong>{{ $item->discount ? $item->discount . '%' : '-' }}</strong> |
                    Delivery:
                    <strong>{{ $item->delivery_charge ? '₹' . number_format($item->delivery_charge, 2) : 'Free' }}</strong>
                  </p>

                  <!-- Quantity Update -->
                  <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center">
                    @csrf
                    @method('PATCH')
                    <input type="number" min="1" max="10" name="quantity" value="{{ $item->quantity }}"
                      class="form-control form-control-sm me-2" style="width: 80px;">
                    <button class="btn btn-sm btn-outline-primary">Update</button>
                  </form>
                </div>
              </div>

              <!-- Line Total + Remove -->
              <div class="text-end">
                @php
                  $price = (float) $item->price;
                  $disc = (float) $item->discount;
                  $qty = (int) $item->quantity;
                  $delivery = (float) $item->delivery_charge;
                  $base = $price * $qty;
                  $less = $disc > 0 ? ($base * ($disc / 100)) : 0;
                  $lineTotal = $base - $less + $delivery;
                @endphp
                <h5 class="text-danger fw-bold">₹{{ number_format($lineTotal, 2) }}</h5>
                <form method="POST" action="{{ route('cart.remove', $item) }}">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger mt-2"><i class="bi bi-x-circle"></i> Remove</button>
                </form>
                <form method="POST" action="{{ route('cart.moveToWishlist', $item) }}" class="mt-2">
                  @csrf
                  <button class="btn btn-sm btn-outline-warning"><i class="bi bi-heart"></i> Move to Wishlist</button>
                </form>
              </div>
            </div>
          @endforeach
        @endif
      </div>

      <!-- Cart Summary -->
      <div class="col-lg-4">
        @if($items->count())
          <div class="cart-summary">
            <h5 class="mb-3">Order Summary</h5>
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal</span>
              <span>₹{{ number_format($totals['subtotal'], 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Discount</span>
              <span>-₹{{ number_format($totals['discountTotal'], 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Delivery</span>
              <span>₹{{ number_format($totals['deliveryTotal'], 2) }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <strong>Total</strong>
              <strong class="text-danger">₹{{ number_format($totals['total'], 2) }}</strong>
            </div>
            <div class="d-grid gap-2 mt-4">
              <a href="{{ route('cart.checkout.page') }}"
                class="btn btn-success btn-lg fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-bag-check-fill"></i> Checkout
              </a>

              <a href="{{ route('buyer.dashboard') }}"
                class="btn btn-outline-primary btn-lg fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-arrow-left-circle"></i> Continue Shopping
              </a>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>