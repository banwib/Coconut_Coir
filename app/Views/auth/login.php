<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0" style="border-radius: 20px;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                    <h2 class="premium-heading h3">Welcome back</h2>
                    <p class="text-muted small">Sign in to your CoirCraft account</p>
                </div>

                <?php if (session()->getFlashdata('message')): ?>
                    <div class="alert alert-<?= session()->getFlashdata('status') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                        <?= esc(session()->getFlashdata('message')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (! empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= esc($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('/login') ?>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill px-4" value="<?= esc(old('email')) ?>" required autofocus>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-semibold mb-0">Password</label>
                            <a href="<?= base_url('/forgot-password') ?>" class="text-decoration-none small text-primary fw-medium">Forgot Password?</a>
                        </div>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control rounded-pill px-4" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill shadow-sm">Sign In</button>
                <?= form_close() ?>

                <p class="text-center text-muted small mt-4 mb-0">
                    New to CoirCraft? <a href="<?= site_url('signup') ?>" class="text-success text-decoration-none fw-bold">Create an account</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
