<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="premium-heading mb-4">Transaction History</h2>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-history fa-4x text-muted opacity-25"></i>
            </div>
            <h3>No orders yet</h3>
            <p class="text-muted">You haven't made any transactions yet. Your future orders will appear here.</p>
            <a href="<?= site_url('products') ?>" class="btn btn-primary mt-3">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>Date</th>
                                <th>Payment Method</th>
                                <th>Delivery</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td class="ps-4">#CC-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                    <td class="text-uppercase"><?= esc($order['payment_method']) ?></td>
                                    <td class="text-capitalize"><?= esc($order['delivery_method']) ?></td>
                                    <td class="fw-bold">₱<?= number_format($order['total_amount'], 2) ?></td>
                                    <td>
                                        <?php if ($order['status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Processing</span>
                                        <?php elseif ($order['status'] === 'completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Cancelled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button class="btn btn-sm btn-outline-primary" disabled>View Items</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
