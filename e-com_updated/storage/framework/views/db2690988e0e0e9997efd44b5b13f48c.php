
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 220px;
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
            margin-left: 220px;
            padding: 20px;
        }

        /* Cards */
        .stat-card {
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Table */
        .table thead th,
        .table tbody td {
            vertical-align: middle;
            text-align: center;
        }

        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar {
                left: -220px;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        }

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
    
    <div class="menu-toggle d-md-none">
        <i class="bi bi-list"></i>
    </div>

    
    <div class="sidebar d-flex flex-column p-3" id="sidebarMenu">
        <!-- Replace text with logo -->
        <div class="text-center mb-4">
           <img src="<?php echo e(asset('asset/images/grabbasket.png')); ?>" 
     alt="Grab Basket Admin Panel" 
     class="img" 
     style="max-height: 60px;">

        </div>

        <ul class="nav nav-pills flex-column">
            <li><a class="nav-link active" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a class="nav-link" href="/admin/products"><i class="bi bi-box-seam"></i> Products</a></li>
            <li><a class="nav-link" href="/admin/orders"><i class="bi bi-cart-check"></i> Orders</a></li>
            <li><a class="nav-link" href="/admin/manageuser"><i class="bi bi-people"></i> Users</a></li>
            <li><a class="nav-link" href="<?php echo e(route('admin.bulkProductUpload')); ?>"><i class="bi bi-upload"></i> Bulk Product Upload</a></li>
            <li><a class="nav-link text-danger" href="<?php echo e(route('admin.logout')); ?>">
                    <i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>


    
    <div class="content">
        <div class="container-fluid">
            <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>

            
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card text-center p-3 bg-light">
                        <div class="text-primary fs-2"><i class="bi bi-box-seam"></i></div>
                        <h6 class="mt-2">Products</h6>
                        <p class="display-6 fw-bold"><?php echo e($products->count()); ?></p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card text-center p-3 bg-light">
                        <div class="text-success fs-2"><i class="bi bi-cart-check"></i></div>
                        <h6 class="mt-2">Orders</h6>
                        <p class="display-6 fw-bold"><?php echo e($ordersCount->count()); ?></p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card text-center p-3 bg-light">
                        <div class="text-warning fs-2"><i class="bi bi-person-badge"></i></div>
                        <h6 class="mt-2">Sellers</h6>
                        <p class="display-6 fw-bold"><?php echo e($sellersCount); ?></p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card text-center p-3 bg-light">
                        <div class="text-danger fs-2"><i class="bi bi-people"></i></div>
                        <h6 class="mt-2">Buyers</h6>
                        <p class="display-6 fw-bold"><?php echo e($buyersCount); ?></p>
                    </div>
                </div>
            </div>

            
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-cart-check"></i> Orders List</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Ordered At</th>
                                <th>Courier Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ordersCount; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($order->id); ?></td>
                                    <td><?php echo e($order->customer->name ?? 'Unknown'); ?></td>
                                    <td><?php echo e($order->product->name ?? '-'); ?></td>
                                    <td><?php echo e($order->quantity); ?></td>
                                    <td>₹<?php echo e(number_format($order->amount, 2)); ?></td>
                                    <td>
                                        <?php if($order->status === 'Delivered'): ?>
                                            <span class="badge bg-success"><?php echo e($order->status); ?></span>
                                        <?php elseif($order->status === 'Pending'): ?>
                                            <span class="badge bg-warning"><?php echo e($order->status); ?></span>
                                        <?php elseif($order->status === 'Cancelled'): ?>
                                            <span class="badge bg-danger"><?php echo e($order->status); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?php echo e($order->status); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($order->payment_method); ?></td>
                                    <td><?php echo e($order->created_at->format('d M Y, h:i A')); ?></td>
                                    <td>
                                        <form method="POST" action="<?php echo e(route('orders.updateTracking', $order)); ?>" class="d-flex gap-2 align-items-center">
                                            <?php echo csrf_field(); ?>
                                            <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="Tracking Number" value="<?php echo e($order->tracking_number); ?>" required>
                                            <button type="submit" class="btn btn-sm btn-outline-success">Save</button>
                                        </form>
                                        <?php if($order->tracking_number): ?>
                                            <div class="mt-1 text-success small">Tracking #: <strong><?php echo e($order->tracking_number); ?></strong></div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-muted">No orders found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        const toggleBtn = document.querySelector('.menu-toggle');
        const sidebar = document.getElementById('sidebarMenu');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH E:\grab1\e-commerce project\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>