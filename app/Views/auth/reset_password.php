<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-lock-open fa-lg"></i>
                        </div>
                        <h2 class="fw-bold h4">Set New Password</h2>
                        <p class="text-muted small">Please enter your new password below.</p>
                    </div>

                    <?php if (isset($validation)): ?>
                        <div class="alert alert-danger border-0 rounded-3 mb-4 small">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('/reset-password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="token" value="<?= $token ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" class="form-control bg-light border-start-0 py-2" placeholder="At least 6 characters" required>
                                <span class="input-group-text bg-light border-start-0 rounded-end-pill pe-3 cursor-pointer toggle-password">
                                    <i class="fas fa-eye text-muted"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                    <i class="fas fa-check-circle text-muted"></i>
                                </span>
                                <input type="password" name="password_confirm" class="form-control bg-light border-start-0 rounded-end-pill py-2" placeholder="Repeat password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold mb-3 shadow-sm">
                            Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
