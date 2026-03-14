<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h4 class="premium-heading mb-4">Delivery & Payment Details</h4>
                
                <?= form_open(site_url('checkout/placeOrder')) ?>
                    <div class="mb-4">
                        <h5><i class="fas fa-shipping-fast me-2"></i>Shipping Information</h5>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-1"><strong><?= esc($user['name']) ?></strong></p>
                            <p class="mb-1 text-muted"><?= esc($user['mobile_number']) ?></p>
                            <p class="mb-0 text-muted"><?= esc($user['address']) ?></p>
                            <a href="<?= site_url('profile') ?>" class="btn btn-link btn-sm p-0 mt-2 text-decoration-none">Change Address</a>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-4">
                        <h5><i class="fas fa-truck me-2"></i>Delivery Method</h5>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="radio" class="btn-check" name="delivery_method" id="delivery" value="delivery" checked>
                                <label class="btn btn-outline-primary w-100 py-3" for="delivery">
                                    <i class="fas fa-home mb-2 d-block"></i>
                                    Door Delivery
                                </label>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="radio" class="btn-check" name="delivery_method" id="pickup" value="pickup">
                                <label class="btn btn-outline-primary w-100 py-3" for="pickup">
                                    <i class="fas fa-store mb-2 d-block"></i>
                                    Store Pickup
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5><i class="fas fa-credit-card me-2"></i>Payment Method</h5>
                        <select name="payment_method" class="form-select form-select-lg mb-3">
                            <option value="cod">Cash on Delivery (COD)</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="gcash">GCash</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-pill">Complete Purchase</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-4">Order Summary</h4>
                <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><?= $item['quantity'] ?>x <?= esc($item['name']) ?></span>
                        <span>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <h4 class="fw-bold">Total</h4>
                    <h4 class="fw-bold text-success">₱<?= number_format($total, 2) ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
