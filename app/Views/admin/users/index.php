<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<form method="get" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search name or email..." value="<?= esc($search ?? '') ?>">
    </div>
    <div class="col-md-2">
        <select name="role" class="form-select">
            <option value="">All roles</option>
            <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= ($role ?? '') === 'user' ? 'selected' : '' ?>>User</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="1" <?= (string)($status ?? '') === '1' ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (string)($status ?? '') === '0' ? 'selected' : '' ?>>Disabled</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="order_by" class="form-select">
            <option value="id" <?= ($orderBy ?? '') === 'id' ? 'selected' : '' ?>>ID</option>
            <option value="name" <?= ($orderBy ?? '') === 'name' ? 'selected' : '' ?>>Name</option>
            <option value="email" <?= ($orderBy ?? '') === 'email' ? 'selected' : '' ?>>Email</option>
        </select>
    </div>
    <div class="col-md-1">
        <select name="order_dir" class="form-select">
            <option value="asc" <?= ($orderDir ?? 'asc') === 'asc' ? 'selected' : '' ?>>Asc</option>
            <option value="desc" <?= ($orderDir ?? '') === 'desc' ? 'selected' : '' ?>>Desc</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i>Apply</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th width="140">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="6" class="text-center text-muted">No users found.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= esc($u['name']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'info' ?>"><?= esc($u['role']) ?></span></td>
                        <td>
                            <?= (int) ($u['is_active'] ?? 1) === 1
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-secondary">Disabled</span>' ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <?php if ((int) $u['id'] !== (int) session()->get('admin_user_id')): ?>
                                <?= form_open('admin/users/toggle/' . $u['id'], ['class' => 'd-inline admin-toggle-form']) ?>
                                    <button type="submit" class="btn btn-sm <?= (int) ($u['is_active'] ?? 1) === 1 ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-toggle-status" title="Enable/Disable">
                                        <i class="fas <?= (int) ($u['is_active'] ?? 1) === 1 ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                                    </button>
                                <?= form_close() ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (isset($pager) && $pager->getPageCount() > 1): ?>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="text-muted small mb-0"><?= $pager->getDetails() ?></p>
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
