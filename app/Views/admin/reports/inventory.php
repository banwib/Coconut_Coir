<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Detailed Inventory Report</h4>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Print Report</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="pe-4">Added Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td class="ps-4"><?= esc($p['name']) ?></td>
                            <td><?= esc($p['category_name']) ?></td>
                            <td>₱<?= number_format($p['price'], 2) ?></td>
                            <td>
                                <?php if ($p['is_active']): ?>
                                    <span class="badge bg-success-subtle text-success border border-success">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-muted small"><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white text-muted small">
        Report generated on: <?= date('F d, Y h:i A') ?>
    </div>
</div>

<?= $this->endSection() ?>
