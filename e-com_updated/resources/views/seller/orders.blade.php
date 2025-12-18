<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Seller</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0px 6px 14px rgba(0, 0, 0, 0.08);
        }
        .status-badge {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-confirmed { background-color: #d1ecf1; color: #0c5460; }
        .status-paid { background-color: #d4edda; color: #155724; }
        .status-shipped { background-color: #e2e3e5; color: #383d41; }
        .status-delivered { background-color: #d4edda; color: #155724; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-shop"></i> Seller Dashboard</a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('seller.dashboard') }}" class="btn btn-light btn-sm"><i class="bi bi-house"></i> Dashboard</a>
                <x-notification-bell />
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4"><i class="bi bi-box-seam text-success"></i> My Orders</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($orders->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-box" style="font-size: 5rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">No orders found</h4>
                        <p class="text-muted">Orders for your products will appear here!</p>
                    </div>
                @else
                    @foreach($orders as $order)
                        <div class="order-card">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="fw-semibold mb-1">{{ $order->product->name }}</h5>
                                            <small class="text-muted">Order #{{ $order->id }} • {{ $order->created_at->format('d M Y, h:i A') }}</small>
                                        </div>
                                        <span class="status-badge status-{{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>

                                    <div class="mb-3">
                                        <p class="mb-1"><strong>Buyer:</strong> {{ $order->buyerUser->name ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Amount:</strong> ₹{{ number_format($order->amount, 2) }}</p>
                                        <p class="mb-1"><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</p>
                                        <p class="mb-1"><strong>Payment Reference:</strong> {{ $order->payment_reference }}</p>
                                        @if($order->product->gift_option)
                                            <p class="mb-1 text-warning"><i class="bi bi-gift"></i> Gift option available</p>
                                        @endif
                                    </div>

                                    <!-- Delivery Address -->
                                    <div class="mb-3">
                                        <h6 class="fw-semibold">Delivery Address:</h6>
                                        <p class="mb-0 text-muted">
                                            {{ $order->delivery_address }}<br>
                                            {{ $order->delivery_city }}, {{ $order->delivery_state }} - {{ $order->delivery_pincode }}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    @if($order->product->image)
                                        <img src="{{ asset('storage/' . $order->product->image) }}" 
                                             alt="{{ $order->product->name }}" 
                                             class="img-fluid rounded mb-3" 
                                             style="max-height: 120px; object-fit: cover;">
                                    @endif
                                    
                                    <!-- Order Status Update -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Update Status:</label>
                                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}" class="d-flex gap-2 mb-2">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                        </form>
                                        <!-- Tracking Number Form -->
                                        @if(in_array($order->status, ['shipped', 'confirmed']))
                                            <form method="POST" action="{{ route('orders.updateTracking', $order) }}" class="d-flex gap-2 align-items-center">
                                                @csrf
                                                <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="Tracking Number" value="{{ $order->tracking_number }}" required>
                                                <button type="submit" class="btn btn-sm btn-outline-success">Save Tracking</button>
                                            </form>
                                            @if($order->tracking_number)
                                                <div class="mt-1 text-success small">Tracking #: <strong>{{ $order->tracking_number }}</strong></div>
                                            @endif
                                        @endif
                                    </div>
                                    
                                    <!-- Quick Actions -->
                                    <div class="d-grid gap-2">
                                        @if($order->status === 'pending' || $order->status === 'paid')
                                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="btn btn-success btn-sm w-100">
                                                    <i class="bi bi-check-circle"></i> Confirm Order
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($order->status === 'confirmed')
                                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="shipped">
                                                <button type="submit" class="btn btn-info btn-sm w-100">
                                                    <i class="bi bi-truck"></i> Mark as Shipped
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>