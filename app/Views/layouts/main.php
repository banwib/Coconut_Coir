<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($title ?? 'CoirCraft') ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('css/main.css') ?>" rel="stylesheet">
</head>
<body>
    <?= view('partials/navbar') ?>

    <div class="container mt-4">
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-<?= session()->getFlashdata('status') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                <?= esc(session()->getFlashdata('message')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="row">

            <?php if (isset($categories)) : ?>
            <?= view('partials/aside') ?>
            <?php endif; ?>

            <main class="<?= isset($categories) ? 'col-md-9' : 'col-md-12' ?>">
                <?= $this->renderSection('content') ?>
            <!-- This is where page content will be injected -->
            </main>
        </div>
    </div>
    
    <?= view('partials/footer') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>