<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0" style="border-radius: 20px;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-seedling fa-3x text-success mb-3"></i>
                    <h2 class="premium-heading h3">Join CoirCraft</h2>
                    <p class="text-muted small">Create your sustainable shopping account</p>
                </div>

                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= $validation->listErrors() ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('/signup') ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Complete Name</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" value="<?= esc(old('name')) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3" value="<?= esc(old('email')) ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Shipping Address</label>
                        <textarea name="address" class="form-control rounded-4 px-3" rows="2" required placeholder="Street, City, Zip Code"><?= esc(old('address')) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Mobile Number</label>
                        <input type="text" name="mobile_number" class="form-control rounded-pill px-3" value="<?= esc(old('mobile_number')) ?>" placeholder="e.g. 09123456789" required>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill px-3" minlength="6" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Confirm Password</label>
                            <input type="password" name="password_confirm" class="form-control rounded-pill px-3" minlength="6" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill shadow-sm">Create Account</button>
                <?= form_close() ?>

                <p class="text-center text-muted small mt-4 mb-0">
                    Already have an account? <a href="<?= site_url('login') ?>" class="text-success text-decoration-none fw-bold">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
