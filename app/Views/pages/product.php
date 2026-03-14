<?= $this->extend('layouts/main') ?>
<!-- Connect this page to the main layout -->
<?= $this->section('content') ?>
<!-- Starts the content block -->

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-transparent p-0 mb-0">
            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none text-muted small"><i
                        class="fas fa-home me-1"></i>Home</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('/store/category/' . $product['category_slug']) ?>"
                    class="text-decoration-none text-muted small"><?= esc($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active small text-primary fw-medium" aria-current="page">
                <?= esc($product['name']) ?>
            </li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="product-gallery">
                <div class="main-image-wrapper card border-0 shadow-lg rounded-5 overflow-hidden mb-3">
                    <img src="<?= base_url('images/' . esc($product['image'])) ?>"
                        class="img-fluid w-100 transition-transform hover-zoom" alt="<?= esc($product['name']) ?>"
                        id="mainImage">
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-3">
                        <div class="thumbnail card border-2 border-primary rounded-4 overflow-hidden cursor-pointer">
                            <img src="<?= base_url('images/' . esc($product['image'])) ?>" class="img-fluid"
                                alt="View 1">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="product-info-wrapper ps-lg-4">
                <div class="mb-2">
                    <span
                        class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-medium">
                        <i class="fas fa-tag me-1"></i><?= esc($product['category_name']) ?>
                    </span>
                    <span
                        class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2 fw-medium ms-1">
                        <i class="fas fa-check-circle me-1"></i>In Stock
                    </span>
                </div>

                <h1 class="fw-extrabold display-5 mb-3 text-dark"><?= esc($product['name']) ?></h1>

                <div class="pricing-card bg-light p-4 rounded-5 mb-4 border-0">
                    <div class="d-flex align-items-center">
                        <span class="h2 fw-bold text-success mb-0">₱<?= number_format($product['price'], 2) ?></span>
                        <span class="text-muted small ms-2 px-2 border-start">Tax inclusive</span>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold mb-3 text-uppercase small text-muted letter-spacing-1">Description</h5>
                    <p class="text-muted lh-lg"><?= nl2br(esc($product['description'])) ?></p>
                </div>

                <div class="features-grid row g-3 mb-5">
                    <div class="col-6">
                        <div class="d-flex align-items-center text-muted small">
                            <div class="bg-secondary bg-opacity-10 text-secondary p-2 rounded-3 me-2">
                                <i class="fas fa-leaf"></i>
                            </div>
                            100% Organic
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center text-muted small">
                            <div class="bg-secondary bg-opacity-10 text-secondary p-2 rounded-3 me-2">
                                <i class="fas fa-recycle"></i>
                            </div>
                            Eco-Friendly
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center text-muted small">
                            <div class="bg-secondary bg-opacity-10 text-secondary p-2 rounded-3 me-2">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            Locally Sourced
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center text-muted small">
                            <div class="bg-secondary bg-opacity-10 text-secondary p-2 rounded-3 me-2">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            Quality Tested
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-3">
                    <?= form_open(site_url('cart/add/' . $product['id'])) ?>
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit"
                                class="btn btn-primary btn-lg w-100 py-3 rounded-pill fw-bold shadow active-scale">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                    <?= form_close() ?>
                    <a href="<?= site_url('/') ?>"
                        class="btn btn-outline-secondary btn-lg py-3 rounded-pill fw-medium border-2">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <p class="text-muted x-small d-flex align-items-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Fast delivery within 3-5 business days. Safe and secure checkout.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<!-- Ends the content block -->