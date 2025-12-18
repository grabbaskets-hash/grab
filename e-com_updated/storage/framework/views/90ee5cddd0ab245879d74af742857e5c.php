<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="bi bi-receipt"></i> Order #<?php echo e($order->id); ?></h2>
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title"><?php echo e($order->product->name ?? 'Product'); ?></h4>
                <p><strong>Status:</strong> <span class="badge bg-primary"><?php echo e(ucfirst($order->status)); ?></span></p>
                <p><strong>Amount:</strong> ₹<?php echo e(number_format($order->amount, 2)); ?></p>
                <p><strong>Payment Method:</strong> <?php echo e(ucfirst($order->payment_method)); ?></p>
                <p><strong>Payment Reference:</strong> <?php echo e($order->payment_reference); ?></p>
                <?php if($order->tracking_number): ?>
                    <p><strong>Tracking Number:</strong> <span class="badge bg-success"><?php echo e($order->tracking_number); ?></span></p>
                <?php endif; ?>
                <hr>
                <h5>Delivery Address</h5>
                <p><?php echo e($order->delivery_address); ?><br>
                <?php echo e($order->delivery_city); ?>, <?php echo e($order->delivery_state); ?> - <?php echo e($order->delivery_pincode); ?></p>
                <hr>
                <p><strong>Order Date:</strong> <?php echo e($order->created_at->format('d M Y, h:i A')); ?></p>
            </div>
        </div>
        <a href="<?php echo e(route('orders.track')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Orders</a>
    </div>
</body>
</html>
<?php /**PATH E:\grab1\e-commerce project\resources\views/orders/show.blade.php ENDPATH**/ ?>