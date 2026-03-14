<?= $this->extend('layouts/main') ?>
<!-- Connect this page to the main layout -->
<?= $this->section('content') ?>
<!-- Starts the content block -->

<h1>About Us</h1>
<p><?= esc($aboutText) ?></p>

<?= $this->endSection() ?>
<!-- Ends the content block -->