<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card bg-success text-white shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title opacity-75"><i class="fas fa-coins me-2"></i>Daily Sales</h5>
                <h2 class="card-text">₱<?= number_format($dailySales ?? 0, 2) ?></h2>
                <small>Updated just now</small>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title opacity-75"><i class="fas fa-calendar-alt me-2"></i>Monthly Sales</h5>
                <h2 class="card-text">₱<?= number_format($monthlySales ?? 0, 2) ?></h2>
                <small>For <?= date('F Y') ?></small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-muted fw-light">Total Products</h5>
                <p class="card-text h3"><?= (int) ($productCount ?? 0) ?></p>
                <a href="<?= base_url('/admin/products') ?>" class="small text-decoration-none">View All</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <h5 class="card-title text-muted fw-light">Low Stock / Inactive</h5>
                <p class="card-text h3 text-warning"><?= (int) ($inactiveItems ?? 0) ?></p>
                <span class="small">Inventory Report</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-muted fw-light">Categories</h5>
                <p class="card-text h3"><?= (int) ($categoryCount ?? 0) ?></p>
                <a href="<?= base_url('/admin/categories') ?>" class="small text-decoration-none">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-muted fw-light">Active Users</h5>
                <p class="card-text h3"><?= (int) ($userCount ?? 0) ?></p>
                <a href="<?= base_url('/admin/users') ?>" class="small text-decoration-none">Manage Users</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
