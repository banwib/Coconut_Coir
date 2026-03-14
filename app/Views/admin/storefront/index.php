<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0">Modify Homepage Storefront</h4>
                <p class="text-muted small mb-0">Update the hero section and featured text seen by customers.</p>
            </div>
            <div class="card-body p-4">
                <?= form_open(site_url('admin/storefront/update')) ?>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Hero Title</label>
                        <input type="text" name="hero_title" class="form-control" value="<?= esc($settings['hero_title']) ?>" required>
                        <div class="form-text">This is the main headline on the home page.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Hero Subtitle</label>
                        <textarea name="hero_subtitle" class="form-control" rows="3" required><?= esc($settings['hero_subtitle']) ?></textarea>
                        <div class="form-text">This text appears below the hero title.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2"><i class="fas fa-save me-2"></i>Save Storefront Changes</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
        
        <div class="mt-4 card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h6><i class="fas fa-info-circle me-2"></i>Note:</h6>
                <p class="small mb-0 text-muted">For more structural changes (adding/removing products), please use the <strong>Product Management</strong> section.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
