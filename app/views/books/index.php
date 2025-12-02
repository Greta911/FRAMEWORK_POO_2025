<?php Core\Template::startSection('title') ?>
<h2 class="text-xl font-semibold tracking-tight">Latest books</h2>
<?php Core\Template::endSection() ?>
<?php Core\Template::startSection('content') ?>
<?php include '../app/views/books/_index.php'; ?>
<?php Core\Template::endSection() ?>