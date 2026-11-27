<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('modul2/style.css') ?>">
<div style="margin-top: 20px; padding: 15px; background: #c9c9db;">
    <h3>Materi Praktikum Modul 2</h3>
    <p>Isi Praktikum Pada Modul 2 yaitu materi tentang CSS : </p>

    <a href="<?= base_url('praktikum/modul2/background') ?>">
        Lihat Praktikum Background
    </a>
</div>

<?= $this->endSection() ?>
