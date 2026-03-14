<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= base_url('/admin/products/create') ?>" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add Product</a>
</div>

<!-- Search, filter, sort -->
<form method="get" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search name or description..." value="<?= esc($search ?? '') ?>">
    </div>
    <div class="col-md-2">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (string)($categoryId ?? '') === (string)$c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="1" <?= (string)($status ?? '') === '1' ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (string)($status ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="sort_by" class="form-select">
            <option value="id" <?= ($sortBy ?? '') === 'id' ? 'selected' : '' ?>>ID</option>
            <option value="name" <?= ($sortBy ?? '') === 'name' ? 'selected' : '' ?>>Name</option>
            <option value="price" <?= ($sortBy ?? '') === 'price' ? 'selected' : '' ?>>Price</option>
        </select>
    </div>
    <div class="col-md-1">
        <select name="sort_dir" class="form-select">
            <option value="asc" <?= ($sortDir ?? 'asc') === 'asc' ? 'selected' : '' ?>>Asc</option>
            <option value="desc" <?= ($sortDir ?? '') === 'desc' ? 'selected' : '' ?>>Desc</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i>Apply</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th width="140">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="6" class="text-center text-muted">No products found.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= esc($p['category_name'] ?? '-') ?></td>
                        <td>₱<?= number_format((float) $p['price'], 2) ?></td>
                        <td>
                            <?= (int) $p['is_active'] === 1
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-secondary">Inactive</span>' ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <?= form_open('admin/products/toggle/' . $p['id'], ['class' => 'd-inline admin-toggle-form']) ?>
                                <button type="submit" class="btn btn-sm <?= (int) $p['is_active'] === 1 ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-toggle-status" title="Toggle status">
                                    <i class="fas <?= (int) $p['is_active'] === 1 ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                                </button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (isset($pager) && $pager->getPageCount() > 1): ?>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="text-muted small mb-0"><?= $pager->getDetails() ?></p>
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
