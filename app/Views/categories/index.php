<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Data Kategori</h2>

<a href="/categories/create">+ Tambah Kategori</a>

<?php if(session()->getFlashdata('success')): ?>
    <p style="color:green;">
        <?= session()->getFlashdata('success') ?>
    </p>
<?php endif; ?>

<ul>
<?php foreach($categories as $c): ?>
    <li><?= $c['name'] ?></li>
<?php endforeach; ?>
</ul>

<?= $this->endSection() ?>
