<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar Info -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 100px; height: 100px;">
                        <i class="fas fa-user-circle fa-4xl"></i>
                    </div>
                    <h3 class="fw-bold h4 mb-1"><?= esc($user['name']) ?></h3>
                    <p class="text-muted small mb-3"><?= esc($user['email']) ?></p>
                    <div class="text-start border-top pt-4">
                        <div class="mb-3">
                            <label class="text-muted small fw-bold text-uppercase d-block mb-1">Status</label>
                            <span class="badge bg-light text-success border border-success-subtle px-2 py-1">
                                <i class="fas fa-check-circle me-1"></i>Active Account
                            </span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small fw-bold text-uppercase d-block mb-1">Joined Since</label>
                            <span class="text-dark small"><i
                                    class="far fa-calendar-alt me-2 text-muted"></i><?= date('F j, Y', strtotime($user['created_at'])) ?></span>
                        </div>
                        <div>
                            <label class="text-muted small fw-bold text-uppercase d-block mb-1">Quick Links</label>
                            <a href="<?= site_url('transactions') ?>"
                                class="btn btn-outline-primary btn-sm rounded-pill w-100 mt-2">
                                <i class="fas fa-history me-1"></i>Order History
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h4 class="fw-bold text-primary mb-1">Profile Settings</h4>
                    <p class="text-muted small">Keep your personal information up to date for better service.</p>
                </div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('message')): ?>
                        <div
                            class="alert alert-<?= session()->getFlashdata('status') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show border-0 rounded-3 mb-4">
                            <?= esc(session()->getFlashdata('message')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('validation')): ?>
                        <div class="alert alert-danger border-0 rounded-3 mb-4 small">
                            <?= session()->getFlashdata('validation')->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <?= form_open('/profile/update') ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 ps-3">
                                    <i class="fas fa-user text-muted small"></i>
                                </span>
                                <input type="text" name="name" class="form-control bg-light border-start-0"
                                    value="<?= esc(old('name', $user['name'])) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 ps-3">
                                    <i class="fas fa-phone text-muted small"></i>
                                </span>
                                <input type="text" name="mobile_number" class="form-control bg-light border-start-0"
                                    value="<?= esc(old('mobile_number', $user['mobile_number'])) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Delivery Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 ps-3 pt-2 align-items-start">
                                <i class="fas fa-map-marker-alt text-muted small mt-1"></i>
                            </span>
                            <textarea name="address" class="form-control bg-light border-start-0" rows="3"
                                required><?= esc(old('address', $user['address'])) ?></textarea>
                        </div>
                        <div class="form-text small text-muted">This address will be used for your future orders.</div>
                    </div>

                    <div class="bg-light p-3 rounded-4 mb-4 border border-light-subtle">
                        <label class="form-label small fw-bold text-primary mb-2">Security Update</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 ps-3">
                                <i class="fas fa-lock text-muted small"></i>
                            </span>
                            <input type="password" name="password" class="form-control border-start-0"
                                placeholder="Enter new password to change">
                        </div>
                        <div class="form-text xx-small">Leave blank if you don't want to change your password.</div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3">
                        <span id="save-msg" class="text-success small opacity-0 transition-opacity">
                            <i class="fas fa-check-circle me-1"></i>Values saved
                        </span>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
                            Save Changes
                        </button>
                    </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>