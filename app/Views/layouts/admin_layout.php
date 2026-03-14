<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Admin Dashboard') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap and FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- admin panel custom styles -->
    <style>
        body {
            min-height: 100vh;
            overflow-x: hidden;
        }
        .sidebar {
            width: 220px;
            background-color: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        main {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .btn-toggle-status i {
            transition: transform 0.2s ease;
        }
        .btn-toggle-status:active:not(:disabled) i {
            transform: scale(0.9);
        }
        .btn-toggle-status.is-loading {
            pointer-events: none;
            opacity: 0.8;
        }
    </style>
</head>
<body>   
    <!-- Mobile Top Bar -->
    <nav class="navbar navbar-dark bg-dark d-md-none">
        <div class="container-fluid">
            <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand"><i class="fas fa-leaf me-2"></i>CoirCraft Admin</span>
        </div> 
    </nav>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar for mobile (offcanvas) -->
             <div class="offcanvas offcanvas-start bg-dark text-white d-md-none" tabindex="-1" id="sidebar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title"><i class="fas fa-leaf me-2"></i>CoirCraft Admin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body p-3">
                    <ul class="nav nav-pills flex-column">
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/dashboard') ?>" class="nav-link text-white">Dashboard</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/products') ?>" class="nav-link text-white">Products</a>   
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/categories') ?>" class="nav-link text-white">Categories</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/users') ?>" class="nav-link text-white">Users</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/storefront') ?>" class="nav-link text-white">Modify Storefront</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/reports/inventory') ?>" class="nav-link text-white">Inventory Report</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= base_url('/admin/logout') ?>" class="nav-link text-white"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Sidebar for desktop (static column) -->
            <aside class="col-md-3 col-lg-2 bg-dark text-white d-none d-md-block p-3">
                <h4 class="text-center mb-4 text-warning"><i class="fas fa-leaf me-2"></i>CoirCraft</h4>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/dashboard') ?>" class="nav-link text-white">Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/products') ?>" class="nav-link text-white">Products</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/categories') ?>" class="nav-link text-white">Categories</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/users') ?>" class="nav-link text-white">Users</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/storefront') ?>" class="nav-link text-white">Modify Storefront</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/reports/inventory') ?>" class="nav-link text-white">Inventory Report</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= base_url('/admin/logout') ?>" class="nav-link text-white"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </li>
                </ul>
            </aside>

            <!-- Main content -->
            <main class="col-md-9 col-lg-10 p-4 bg-light min-vh-100">
                <header class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3><?= esc($title ?? 'Dashboard') ?></h3>
                </header>
                <?php if (session()->getFlashdata('message') && ! isset($hideFlash)): ?>
                    <div class="alert alert-<?= session()->getFlashdata('status') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                        <?= esc(session()->getFlashdata('message')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
                <footer class="mt-5 text-center text-muted">
                    &copy; <?= date('Y') ?> CoirCraft Admin
                </footer>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.admin-toggle-form').forEach(function(form) {
        form.addEventListener('submit', function() {
            var btn = form.querySelector('.btn-toggle-status');
            if (btn && !btn.classList.contains('is-loading')) {
                btn.classList.add('is-loading');
                btn.disabled = true;
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-toggle-on', 'fa-toggle-off');
                    icon.classList.add('fa-spinner', 'fa-spin');
                }
            }
        });
    });
    </script>
</body>
</html>