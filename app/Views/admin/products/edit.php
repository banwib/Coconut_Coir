<?= $this ->extend('layouts/admin_layout') ?>
<?= $this ->section('content') ?>

<h4>Edit Product</h4>
<p><a href="<?= base_url('/admin/products') ?>" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Back to list</a></p>

<?php if((isset($status) && isset($message)) || (session()->getFlashdata('status') && session()->getFlashdata('message'))): ?>
    <?php $st = isset($status) ? $status : session()->getFlashdata('status'); ?>
    <?php $msg = isset($message) ? $message : session()->getFlashdata('message'); ?>
    <div class="alert alert-<?= $st == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= esc($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php elseif(isset($validation)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $validation->listErrors() ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?= form_open_multipart(base_url('admin/products/update/' . $product['id'])) ?>

    <!-- Product Name -->
    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= old('name', $product['name']) ?>">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"><?= old('description', $product['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="<?= old('price', $product['price']) ?>">
    </div>
    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-select">
            <option value="">Select Category</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= old('category_id', $product['category_id']) == $c['id'] ? 'selected' : '' ?>>
                    <?= esc($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label">Product Image</label>
        <?php if($product['image']): ?>
            <div class="mb-2">
                <img src="<?= base_url('images/' . esc($product['image'])) ?>" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">
                <div class="small text-muted">Current image</div>
            </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
        <div class="form-text">Leave blank to keep current image. Allowed: JPG, JPEG, PNG (Max 2MB)</div>
    </div>

    <button class="btn btn-success">Update Product</button>
    <a href="<?= base_url('/admin/products') ?>" class="btn btn-outline-secondary">Cancel</a>
<?= form_close() ?>

<?= $this ->endSection() ?>