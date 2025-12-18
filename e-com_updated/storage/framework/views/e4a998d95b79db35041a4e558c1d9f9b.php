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
  <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $attributes = $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $component = $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-bag-check-fill"></i> E-Shop</a>
      <div class="d-flex align-items-center gap-2">
        <a href="<?php echo e(route('buyer.dashboard')); ?>" class="btn btn-light btn-sm"><i class="bi bi-house"></i> Dashboard</a>
        <?php if($items->count()): ?>
          <form method="POST" action="<?php echo e(route('cart.clear')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Clear</button>
          </form>
        <?php endif; ?>
        <a href="<?php echo e(route('logout')); ?>" class="btn btn-outline-light btn-sm "
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
            class="bi bi-box-arrow-right"></i> Logout</a>
      </div>

      <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
        <?php echo csrf_field(); ?>
      </form>
    </div>
  </nav>

  <!-- Cart Section -->
  <div class="container mt-4">
    <div class="row">
      <!-- Cart Items -->
      <div class="col-lg-8">
        <h3 class="mb-4"><i class="bi bi-cart-check-fill text-primary"></i> My Shopping Cart</h3>

        <?php if(session('success')): ?>
          <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(!$items->count()): ?>
          <p class="text-muted">Your cart is empty.</p>
        <?php else: ?>
          <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="cart-item d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <?php if(optional($item->product)->image): ?>
                  <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" alt="<?php echo e($item->product->name); ?>"
                    class="product-img">
                <?php endif; ?>

                <div>
                  <h5 class="fw-semibold mb-2"><?php echo e(optional($item->product)->name ?? 'Product'); ?></h5>
                  <p class="text-muted mb-2">
                    Price: <strong>₹<?php echo e(number_format($item->price, 2)); ?></strong> |
                    Discount: <strong><?php echo e($item->discount ? $item->discount . '%' : '-'); ?></strong> |
                    Delivery:
                    <strong><?php echo e($item->delivery_charge ? '₹' . number_format($item->delivery_charge, 2) : 'Free'); ?></strong>
                  </p>

                  <!-- Quantity Update -->
                  <form method="POST" action="<?php echo e(route('cart.update', $item)); ?>" class="d-flex align-items-center">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="number" min="1" max="10" name="quantity" value="<?php echo e($item->quantity); ?>"
                      class="form-control form-control-sm me-2" style="width: 80px;">
                    <button class="btn btn-sm btn-outline-primary">Update</button>
                  </form>
                </div>
              </div>

              <!-- Line Total + Remove -->
              <div class="text-end">
                <?php
                  $price = (float) $item->price;
                  $disc = (float) $item->discount;
                  $qty = (int) $item->quantity;
                  $delivery = (float) $item->delivery_charge;
                  $base = $price * $qty;
                  $less = $disc > 0 ? ($base * ($disc / 100)) : 0;
                  $lineTotal = $base - $less + $delivery;
                ?>
                <h5 class="text-danger fw-bold">₹<?php echo e(number_format($lineTotal, 2)); ?></h5>
                <form method="POST" action="<?php echo e(route('cart.remove', $item)); ?>">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button class="btn btn-sm btn-outline-danger mt-2"><i class="bi bi-x-circle"></i> Remove</button>
                </form>
                <form method="POST" action="<?php echo e(route('cart.moveToWishlist', $item)); ?>" class="mt-2">
                  <?php echo csrf_field(); ?>
                  <button class="btn btn-sm btn-outline-warning"><i class="bi bi-heart"></i> Move to Wishlist</button>
                </form>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      </div>

      <!-- Cart Summary -->
      <div class="col-lg-4">
        <?php if($items->count()): ?>
          <div class="cart-summary">
            <h5 class="mb-3">Order Summary</h5>
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal</span>
              <span>₹<?php echo e(number_format($totals['subtotal'], 2)); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Discount</span>
              <span>-₹<?php echo e(number_format($totals['discountTotal'], 2)); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Delivery</span>
              <span>₹<?php echo e(number_format($totals['deliveryTotal'], 2)); ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <strong>Total</strong>
              <strong class="text-danger">₹<?php echo e(number_format($totals['total'], 2)); ?></strong>
            </div>
            <div class="d-grid gap-2 mt-4">
              <a href="<?php echo e(route('cart.checkout.page')); ?>"
                class="btn btn-success btn-lg fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-bag-check-fill"></i> Checkout
              </a>

              <a href="<?php echo e(route('buyer.dashboard')); ?>"
                class="btn btn-outline-primary btn-lg fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-arrow-left-circle"></i> Continue Shopping
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH E:\grab1\e-commerce project\resources\views/cart/index.blade.php ENDPATH**/ ?>