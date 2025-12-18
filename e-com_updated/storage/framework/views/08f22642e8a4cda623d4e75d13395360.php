
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="bg-light">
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
        <a class="nav-link " href="<?php echo e(route('seller.transactions')); ?>">
          <i class="bi bi-cart-check"></i> Orders
        </a>
      </li>
      <li>
        <a class="nav-link active" href="<?php echo e(route('seller.profile')); ?>">
          <i class="bi bi-person-circle"></i> Profile
        </a>
      </li>
      <li>
        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </li>
    </ul>
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
      <?php echo csrf_field(); ?>
    </form>
  </div>


  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        
        <div class="card shadow mb-4">
          <div class="card-body d-flex flex-column flex-md-row align-items-start gap-4">
            <div class="flex-grow-1">
              <h2 class="fw-bold text-primary text-center mb-2">Seller Profile</h2><br>
              <div class="mb-2">
    <span class="fw-bold fs-4 text-dark"><?php echo e($seller->name); ?></span>
    <small class="text-muted ms-2">(<?php echo e($seller->city); ?>, <?php echo e($seller->state); ?>)</small>
</div>

<div class="mb-2 fs-6">
    <i class="bi bi-envelope-fill text-primary me-1"></i>
    <span class="fw-bold">Email:</span>
    <span class="text-dark"><?php echo e($seller->email); ?></span>
</div>

<div class="mb-3 fs-6">
    <i class="bi bi-telephone-fill text-success me-1"></i>
    <span class="fw-bold">Phone:</span>
    <span class="text-dark"><?php echo e($seller->phone); ?></span>
</div>

              <div class="row g-3">
                <div class="col-md-6">
                  <div class="p-3 border rounded bg-light">
                    <strong>Store Name:</strong>
                    <div><?php echo e($seller->store_name ?? 'N/A'); ?></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 border rounded bg-light">
                    <strong>GST Number:</strong>
                    <div><?php echo e($seller->gst_number ?? 'N/A'); ?></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 border rounded bg-light">
                    <strong>Store Address:</strong>
                    <div><?php echo e($seller->store_address ?? 'N/A'); ?></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 border rounded bg-light">
                    <strong>Store Contact:</strong>
                    <div><?php echo e($seller->store_contact ?? 'N/A'); ?></div>
                  </div>
                </div>
              </div>
            </div>

            
            <?php if(auth()->guard()->check()): ?>
              <?php if(Auth::user()->email === $seller->email): ?>
                <div class="w-100" style="max-width: 350px;">
                  <a href="<?php echo e(route('seller.createProduct')); ?>" class="btn btn-warning w-100 mb-3 fw-semibold shadow">
                    Add Product
                  </a>

                  <form method="POST" action="<?php echo e(route('seller.updateProfile')); ?>" class="border rounded p-3 bg-light">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                      <label for="store_name" class="form-label fw-bold">Store Name</label>
                      <input type="text" id="store_name" name="store_name" class="form-control"
                        value="<?php echo e(old('store_name', $seller->store_name)); ?>">
                    </div>
                    <div class="mb-3">
                      <label for="gst_number" class="form-label fw-bold">GST Number (optional)</label>
                      <input type="text" id="gst_number" name="gst_number" class="form-control"
                        value="<?php echo e(old('gst_number', $seller->gst_number)); ?>">
                    </div>
                    <div class="mb-3">
                      <label for="store_address" class="form-label fw-bold">Store Address</label>
                      <input type="text" id="store_address" name="store_address" class="form-control"
                        value="<?php echo e(old('store_address', $seller->store_address)); ?>">
                    </div>
                    <div class="mb-3">
                      <label for="store_contact" class="form-label fw-bold">Store Contact</label>
                      <input type="text" id="store_contact" name="store_contact" class="form-control"
                        value="<?php echo e(old('store_contact', $seller->store_contact)); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Store Info</button>
                  </form>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>

        
        <div class="card shadow">
          <div class="card-body">
            <h4 class="fw-bold text-secondary mb-4">Products</h4>

            <?php if($products->count()): ?>
              <div class="row g-4">
                <?php $__currentLoopData = $products->sortByDesc('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                      <div class="card-body text-center">
                        <?php if($p->image): ?>
                          <img src="<?php echo e(asset('storage/' . $p->image)); ?>" class="rounded mb-3 border shadow-sm"
                            style="width:120px; height:120px; object-fit:cover;" alt="<?php echo e($p->name); ?>">
                        <?php else: ?>
                          <div class="text-muted fs-1">🖼️</div>
                        <?php endif; ?>

                        <h6 class="fw-bold text-primary"><?php echo e($p->name); ?></h6>
                        <div class="text-muted small mb-2">
                          <?php echo e(optional($p->category)->name); ?> /
                          <?php echo e(optional($p->subcategory)->name); ?>

                        </div>
                        <div class="fw-bold text-success">₹<?php echo e(number_format($p->price, 2)); ?></div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            <?php else: ?>
              <p class="text-center text-muted">No products yet.</p>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH E:\grab1\e-commerce project\resources\views/seller/profile.blade.php ENDPATH**/ ?>