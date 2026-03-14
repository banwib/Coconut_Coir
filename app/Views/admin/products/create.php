<?= $this ->extend('layouts/admin_layout') ?>
<?= $this ->section('content') ?>

<h4>Add Product</h4>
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

<?= form_open_multipart('/admin/products/store') ?>
    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= set_value('name') ?>">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"><?= set_value('description') ?></textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="<?= set_value('price') ?>">
    </div>
    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-select">
            <option value="">Select Category</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= set_value('category_id') == $c['id'] ? 'selected' : '' ?>>
                    <?= esc($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control">
        <div class="form-text">Allowed: JPG, JPEG, PNG (Max 2MB)</div>
    </div>

    <button class="btn btn-success">Save Product</button>
    <a href="<?= base_url('/admin/products') ?>" class="btn btn-outline-secondary">Cancel</a>
<?= form_close() ?>

<?= $this ->endSection() ?>
