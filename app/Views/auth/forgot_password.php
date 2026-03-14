<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-key fa-lg"></i>
                        </div>
                        <h2 class="fw-bold h4">Forgot Password?</h2>
                        <p class="text-muted small">No worries! Enter your email and we'll send you a link to reset your password.</p>
                    </div>

                    <?php if (session()->getFlashdata('message')): ?>
                        <div class="alert alert-<?= session()->getFlashdata('status') ?> alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
                            <?= session()->getFlashdata('message') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('/forgot-password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" class="form-control bg-light border-start-0 rounded-end-pill py-2" placeholder="name@example.com" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold mb-3 shadow-sm transition-transform active-scale">
                            Send Reset Link
                        </button>
                        
                        <div class="text-center">
                            <a href="<?= base_url('/login') ?>" class="text-decoration-none small fw-semibold text-primary">
                                <i class="fas fa-arrow-left me-1"></i> Back to Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
