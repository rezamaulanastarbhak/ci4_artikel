<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<a href="/articles/create">+ Tambah Artikel</a>
<br><br>
<h2>Daftar Artikel</h2>

<ul>
<?php foreach ($articles as $a): ?>
    <li>
        <a href="/article/<?= $a['id'] ?>">
            <?= $a['title'] ?>
        </a>
        <br>
        <small>Kategori: <?= $a['category'] ?></small>
    </li>
<?php endforeach ?>
</ul>

<?= $this->endSection() ?>
