<?= $this->extend('layouts/main') ?>
<!-- Connect this page to the main layout -->
<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="p-5 mb-5 rounded-4 text-white" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= base_url('images/coir_logs.png') ?>'); background-size: cover; background-position: center;">
    <div class="container-fluid py-5">
        <h1 class="display-4 fw-bold"><?= esc($settings['hero_title']) ?></h1>
        <p class="col-md-8 fs-4"><?= esc($settings['hero_subtitle']) ?></p>
        <a href="#shop-now" class="btn btn-warning btn-lg px-4 rounded-pill fw-bold">Shop Our Collection</a>
    </div>
</div>

<div class="row" id="shop-now">
    <div class="col-lg-6 mb-lg-0">
        <form method="get" class="d-flex mb-3">
            <?php if (!empty($activeSlug)): ?>
                <input type="hidden" name="category" value="<?= esc($activeSlug) ?>">
            <?php endif; ?>
            <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="<?= esc(request()->getGet('search')) ?>">
            <button class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>
    <div class="col-lg-6">
        <form method="get" class="d-flex justify-content-lg-end mb-3">
            <?php if (!empty($activeSlug)): ?>
                <input type="hidden" name="category" value="<?= esc($activeSlug) ?>">
            <?php endif; ?>
            <?php if (request()->getGet('search')): ?>
                <input type="hidden" name="search" value="<?= esc(request()->getGet('search')) ?>">
            <?php endif; ?>
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="">Sort by Price</option>
                <option value="price_asc" <?= request()->getGet('sort') === 'price_asc' ? 'selected' : '' ?>>Lowest to Highest</option>
                <option value="price_desc" <?= request()->getGet('sort') === 'price_desc' ? 'selected' : '' ?>>Highest to Lowest</option>
            </select>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h2 class="premium-heading">Our Sustainable Collection</h2>
    </div>
    <?php foreach ($products as $p) : ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 product-card">
                <div class="ratio ratio-1x1 bg-light">
                    <img src="<?= base_url('images/' . esc($p['image'])) ?>" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="<?= esc($p['name']) ?>">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= esc($p['name']) ?></h5>
                    <p class="text-muted small flex-grow-1"><?= character_limiter(esc($p['description']), 60) ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 mb-0 text-success">₱<?= number_format($p['price'], 2) ?></span>
                        <a href="<?= site_url('products/' . esc($p['slug'])) ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div> 
        </div>
    <?php endforeach; ?>

    <?php if (empty($products)): ?>
        <div class="alert alert-warning text-center">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            No Items found in this category.
        </div>
</div>
    <?php endif; ?>

<?= $this->endSection() ?>
<!-- Ends the content block -->