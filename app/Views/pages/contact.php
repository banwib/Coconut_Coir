<?= $this->extend('layouts/main') ?>
<!-- Connect this page to the main layout -->
<?= $this->section('content') ?>
<!-- Starts the content block -->

<h1>Contact Us</h1>

<ul class="list-group">
    <li class="list-group-item">
        <i class="fa-solid fa-envelope"></i> <?= esc($email) ?>
    </li>
    <li class="list-group-item">
        <i class="fa-solid fa-phone"></i> <?= esc($phone) ?>
    </li>
</ul>

<?= $this->endSection() ?>
<!-- Ends the content block -->