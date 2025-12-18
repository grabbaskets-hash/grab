<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      width: 240px;
      background: #212529;
      color: #fff;
      padding-top: 60px;
      transition: all 0.3s;
      z-index: 1000;
    }

    .sidebar .nav-link {
      color: #adb5bd;
      margin: 6px 0;
      border-radius: 6px;
    }

    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
      background: #0d6efd;
      color: #fff;
    }

    .sidebar .nav-link i {
      margin-right: 8px;
    }

    /* Content */
    .content {
      margin-left: 240px;
      padding: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        left: -240px;
      }

      .sidebar.show {
        left: 0;
      }

      .content {
        margin-left: 0;
      }
    }

    /* Toggle button */
    .menu-toggle {
      position: fixed;
      top: 15px;
      left: 15px;
      font-size: 1.8rem;
      cursor: pointer;
      color: #212529;
      z-index: 1101;
    }
  </style>
</head>

<body>
  <!-- Toggle Button (mobile only) -->
  <div class="menu-toggle d-md-none">
    <i class="bi bi-list"></i>
  </div>

  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column p-3" id="sidebarMenu">
    <h4 class="text-white mb-4">MyStore</h4>
    <ul class="nav nav-pills flex-column">
      <li>
        <a class="nav-link" href="<?php echo e(route('seller.createProduct')); ?>">
          <i class="bi bi-plus-circle"></i> Add Product
        </a>
      </li>
      <li>
        <a class="nav-link" href="<?php echo e(route('seller.createCategorySubcategory')); ?>">
          <i class="bi bi-plus-square"></i> Add Category
        </a>
      </li>
      <li>
        <a class="nav-link" href="<?php echo e(route('seller.dashboard')); ?>">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
      </li>
      <li>
        <a class="nav-link active" href="<?php echo e(route('seller.transactions')); ?>">
          <i class="bi bi-cart-check"></i> Orders
        </a>
      </li>
      <li>
        <a class="nav-link" href="<?php echo e(route('seller.profile')); ?>">
          <i class="bi bi-person-circle"></i> Profile
        </a>
      </li>
      <li>
        <a class="nav-link" href="#"
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </li>
    </ul>
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
      <?php echo csrf_field(); ?>
    </form>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="container-fluid mt-4">
      <h2 class="mb-4"><i class="bi bi-cart-check"></i> Orders</h2>

      <?php if(isset($orders) && $orders->count()): ?>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Product</th>
              <th>Quantity</th>
              <th>Total</th>
              <th>Status</th>
              <th>Ordered At</th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e($order->product_id); ?></td>
              <td><?php echo e($order->customer->name ?? 'Unknown'); ?></td>
              <td><?php echo e($order->product->name ?? '-'); ?></td>
              <td><?php echo e($order->quantity); ?></td>
              <td>₹<?php echo e(number_format($order->amount, 2)); ?></td>
              <td>
                <?php if($order->status === 'Delivered'): ?>
                <span class="badge bg-success">Delivered</span>
                <?php elseif($order->status === 'Pending'): ?>
                <span class="badge bg-warning">Pending</span>
                <?php elseif($order->status === 'Cancelled'): ?>
                <span class="badge bg-danger">Cancelled</span>
                <?php else: ?>
                <span class="badge bg-secondary"><?php echo e($order->status); ?></span>
                <?php endif; ?>
              </td>
              <td><?php echo e($order->created_at?->format('d M Y, h:i A')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <p class="text-muted">No orders available yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- JS for toggle -->
  <script>
    const toggleBtn = document.querySelector('.menu-toggle');
    const sidebar = document.getElementById('sidebarMenu');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php /**PATH E:\grab1\e-commerce project\resources\views/seller/transactions.blade.php ENDPATH**/ ?>