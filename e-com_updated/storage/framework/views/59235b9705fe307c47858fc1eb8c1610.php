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
            <li><a class="nav-link" href="/admin/products"><i class="bi bi-box-seam"></i> Products</a></li>
            <li><a class="nav-link active" href="/admin/orders"><i class="bi bi-cart-check"></i> Orders</a></li>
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
                    <div class="card-header bg-gradient bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-cart-check"></i> Orders List</h5>
                        <span class="badge bg-light text-dark"><?php echo e($ordersCount->count()); ?> Orders</span>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>#</th>
                                    <th>Buyer</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tracking #</th>
                                    <th>Payment</th>
                                    <th>Ordered At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $ordersCount; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo e($order->id); ?></td>
                                        <td><i class="bi bi-person-circle text-primary"></i> <?php echo e($order->buyerUser->name ?? 'Unknown'); ?></td>
                                        <td><i class="bi bi-box-seam text-success"></i> <?php echo e($order->product->name ?? '-'); ?></td>
                                        <td><span class="badge bg-info"><?php echo e($order->quantity); ?></span></td>
                                        <td class="fw-semibold text-success">₹<?php echo e(number_format($order->amount, 2)); ?></td>
                                        <td>
                                            <form action="<?php echo e(route('admin.updateOrderStatus', $order->id)); ?>" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                                <?php echo csrf_field(); ?>
                                                <select name="status" class="form-select form-select-sm w-auto">
                                                    <option value="Pending" <?php if($order->status=='Pending'): ?> selected <?php endif; ?>>Pending</option>
                                                    <option value="Shipped" <?php if($order->status=='Shipped'): ?> selected <?php endif; ?>>Shipped</option>
                                                    <option value="Delivered" <?php if($order->status=='Delivered'): ?> selected <?php endif; ?>>Delivered</option>
                                                    <option value="Cancelled" <?php if($order->status=='Cancelled'): ?> selected <?php endif; ?>>Cancelled</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="<?php echo e(route('admin.updateTracking', $order->id)); ?>" method="POST" class="d-flex align-items-center gap-2">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="tracking_number" value="<?php echo e($order->tracking_number); ?>" class="form-control form-control-sm" placeholder="Tracking #">
                                                <button type="submit" class="btn btn-sm btn-outline-success">Save</button>
                                            </form>
                                        </td>
                                        <td>
                                            <?php if($order->payment_method === 'Online'): ?>
                                                <span class="badge bg-primary"><i class="bi bi-credit-card"></i> <?php echo e($order->payment_method); ?></span>
                                            <?php elseif($order->payment_method === 'COD'): ?>
                                                <span class="badge bg-secondary"><i class="bi bi-cash"></i> <?php echo e($order->payment_method); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-dark"><?php echo e($order->payment_method); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><i class="bi bi-calendar-event"></i> <?php echo e($order->created_at->format('d M Y, h:i A')); ?></td>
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
</html>
<?php /**PATH E:\grab1\e-commerce project\resources\views/admin/orders.blade.php ENDPATH**/ ?>