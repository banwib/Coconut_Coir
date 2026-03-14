<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<h4>Edit User</h4>

<?php if (isset($validation)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $validation->listErrors() ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?= form_open(base_url('admin/users/update/' . $user['id'])) ?>
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'] ?? '')) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">New password (leave blank to keep current)</label>
        <input type="password" name="password" class="form-control" placeholder="Min 6 characters">
    </div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
            <option value="user" <?= old('role', $user['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= old('role', $user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
    </div>
    <div class="mb-3">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" <?= (int) old('is_active', $user['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
            <label class="form-check-label">Active (uncheck to disable account)</label>
        </div>
    </div>
    <button type="submit" class="btn btn-success">Update User</button>
    <a href="<?= base_url('/admin/users') ?>" class="btn btn-outline-secondary">Cancel</a>
<?= form_close() ?>

<?= $this->endSection() ?>
