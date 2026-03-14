<?= $this ->extend('layouts/admin_layout') ?>
<?= $this ->section('content') ?>

<h4>Edit Category</h4>
<p><a href="<?= base_url('/admin/categories') ?>" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Back to list</a></p>

<?php if((session()->getFlashdata('status') && session()->getFlashdata('message')) || (isset($status) && isset($message))): ?>
    <?php $st = session()->getFlashdata('status') ? session()->getFlashdata('status') : (isset($status) ? $status : null); ?>
    <?php $msg = session()->getFlashdata('message') ? session()->getFlashdata('message') : (isset($message) ? $message : null); ?>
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

<?= form_open('/admin/categories/update/' . $category['id']) ?>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= set_value('name', $category['name']) ?>">
    </div>

    <button class="btn btn-success">Update Category</button>
    <a href="<?= base_url('/admin/categories') ?>" class="btn btn-outline-secondary">Cancel</a>
<?= form_close() ?>

<?= $this ->endSection() ?>
