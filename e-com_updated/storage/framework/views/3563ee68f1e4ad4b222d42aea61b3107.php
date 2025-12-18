
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Product Upload - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h2 class="mb-4">Bulk Product Upload</h2>
        <form method="POST" action="<?php echo e(route('admin.bulkProductUpload')); ?>" enctype="multipart/form-data" class="card p-4 shadow-sm">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="seller_email" class="form-label">Seller Email</label>
                <select name="seller_email" id="seller_email" class="form-select" required>
                    <option value="">-- Select Seller Email --</option>
                    <?php $__currentLoopData = $sellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $email): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($email); ?>"><?php echo e($email); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="products_file" class="form-label">Products CSV/Excel File</label>
                <input type="file" name="products_file" id="products_file" class="form-control" accept=".csv,.xlsx,.xls" required>
                <div class="form-text">Accepted columns: name, unique_id, category_id, subcategory_id, image, description, price, discount, delivery_charge, gift_option, stock</div>
            </div>
            <div class="mb-3">
                <label for="images" class="form-label">Product Images (filenames must match product unique_id, e.g., UID001.jpg)</label>
                <input class="form-control" type="file" id="images" name="images[]" accept="image/*" multiple webkitdirectory directory>
            </div>
            <button type="submit" class="btn btn-primary">Upload Products</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH E:\grab1\e-commerce project\resources\views/admin/bulk-product-upload.blade.php ENDPATH**/ ?>