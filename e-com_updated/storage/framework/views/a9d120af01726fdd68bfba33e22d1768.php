

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4">My Orders (Seller)</h2>
    <div class="card">
        <div class="card-body">
            <?php if($orders->isEmpty()): ?>
                <div class="alert alert-info">No orders found for you as a seller.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Buyer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Tracking #</th>
                            <th>Placed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($order->id); ?></td>
                            <td><?php echo e($order->product->name ?? '-'); ?></td>
                            <td><?php echo e($order->buyerUser->name ?? '-'); ?></td>
                            <td>₹<?php echo e(number_format($order->amount, 2)); ?></td>
                            <td><?php echo e(ucfirst($order->status)); ?></td>
                            <td>
                                <?php if($order->status === 'placed' || $order->status === 'shipped'): ?>
                                    <form action="<?php echo e(route('orders.updateTracking', $order->id)); ?>" method="POST" class="d-flex align-items-center">
                                        <?php echo csrf_field(); ?>
                                        <input type="text" name="tracking_number" value="<?php echo e($order->tracking_number); ?>" class="form-control form-control-sm me-2" placeholder="Enter tracking #" required>
                                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                    </form>
                                <?php else: ?>
                                    <?php echo e($order->tracking_number ?? '-'); ?>

                                <?php endif; ?>
                            </td>
                            <td><?php echo e($order->created_at->format('d M Y, h:i A')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\grab1\e-commerce project\resources\views/orders/seller-orders.blade.php ENDPATH**/ ?>