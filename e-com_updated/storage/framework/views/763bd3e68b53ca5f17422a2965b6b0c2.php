<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }

        .sidebar .nav-link {
            color: #ddd;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: #495057;
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        .sidebar h4 {
            color: white;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" style="width:240px;">
            <h4 class="mb-4">
                <img src="<?php echo e(asset('asset/images/logo.png')); ?>" alt="Logo" width="40" class="me-2">
                Admin Panel
            </h4>
            <ul class="nav nav-pills flex-column">
                <li><a class="nav-link " href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a class="nav-link active" href="/admin/products"><i class="bi bi-box-seam"></i> Products</a></li>
                <li><a class="nav-link " href="/admin/orders"><i class="bi bi-cart-check"></i> Orders</a></li>
                <li><a class="nav-link" href="/admin/manageuser"><i class="bi bi-people"></i> Users</a></li>
                <li><a class="nav-link text-danger" href="<?php echo e(route('admin.logout')); ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="content flex-grow-1">
            <div class="container-fluid">
                <h1 class="mb-4">Orders Dashboard</h1>

                <div class="card shadow-lg border-0">

                    <div class="card-body table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Si.No</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo e($product->id); ?></td>
                                        <td>
                                            <i class="bi bi-box-seam text-success"></i>
                                            <?php echo e($product->name ?? '-'); ?>

                                        </td>
                                        <td>
                                            <?php if($product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>"
                                                    style="width: 80px; height: 80px; object-fit: content; border-radius: 8px;">
                                            <?php else: ?>
                                                <div
                                                    style="width: 80px; height: 80px; background-color: #e9ecef; border-radius: 8px;">
                                                </div>
                                            <?php endif; ?>

                                        </td>

                                        <td class="fw-semibold text-success">
                                            ₹<?php echo e(number_format($product->price, 2)); ?>

                                        </td>
                                        <td>
                                            <?php if($product->stock > 0): ?>
                                                <span class="badge bg-success">In Stock (<?php echo e($product->stock); ?>)</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                       


                                    </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="text-muted py-3">
                                            <i class="bi bi-inbox fs-4"></i> No orders found.
                                        </td>
                                    </tr>
                                <?php endif; ?>



                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH E:\grab1\e-commerce project\resources\views/admin/products.blade.php ENDPATH**/ ?>