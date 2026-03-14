<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="premium-heading mb-4">Your Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-basket fa-4x text-muted opacity-25"></i>
            </div>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added any sustainable coir products yet.</p>
            <a href="<?= site_url('products') ?>" class="btn btn-primary btn-lg mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3">Product</th>
                                        <th class="py-3">Price</th>
                                        <th class="py-3" style="width: 120px;">Quantity</th>
                                        <th class="py-3">Subtotal</th>
                                        <th class="py-3 pe-4 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?= form_open(site_url('cart/update')) ?>
                                    <?php foreach ($cart as $id => $item): ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?= base_url('images/' . esc($item['image'])) ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="<?= esc($item['name']) ?>">
                                                    <span class="fw-bold text-primary"><?= esc($item['name']) ?></span>
                                                </div>
                                            </td>
                                            <td class="py-3">₱<?= number_format($item['price'], 2) ?></td>
                                            <td class="py-3">
                                                <input type="number" name="quantities[<?= $id ?>]" class="form-control form-control-sm" value="<?= $item['quantity'] ?>" min="1">
                                            </td>
                                            <td class="py-3 fw-bold">₱<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                            <td class="py-3 pe-4 text-end">
                                                <a href="<?= site_url('cart/remove/' . $id) ?>" class="text-danger"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white p-3 text-end">
                        <button type="submit" class="btn btn-outline-secondary">Update Cart</button>
                    </div>
                    <?= form_close() ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Order Summary</h4>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>₱<?= number_format($total, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span>Shipping</span>
                            <span class="text-muted small">Calculated at checkout</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h4 class="fw-bold">Total</h4>
                            <h4 class="fw-bold text-success">₱<?= number_format($total, 2) ?></h4>
                        </div>
                        <a href="<?= site_url('checkout') ?>" class="btn btn-primary btn-lg w-100 py-3 rounded-pill">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
