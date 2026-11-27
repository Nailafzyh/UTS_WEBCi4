
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul9 {
        max-width: 750px;
        margin: 25px auto;
        padding: 30px;
        line-height: 1.8;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: #fff;
    }

    .materi-modul9 h2,
    .materi-modul9 h3 {
        text-align: center;
    }

    .form-modul9 {
        max-width: 400px;
        margin: 20px auto;
    }

    .form-modul9 input {
        width: 100%;
        padding: 10px;
        margin: 5px 0 15px;
        box-sizing: border-box;
    }

    .btn-modul9 {
        padding: 10px 18px;
        border: none;
        border-radius: 5px;
        background: #ffc0cb;
        cursor: pointer;
    }

    .nav-modul9 {
        text-align: center;
        padding: 15px;
        background: #f9f9f9;
        margin: 20px 0;
    }

    .nav-modul9 a {
        margin: 0 8px;
    }

    .pesan-modul9 {
        text-align: center;
        font-weight: bold;
        color: #d9534f;
    }
</style>

<div class="materi-modul9">
    <h2>Modul 9 - Session PHP</h2>
    <p>Latihan penggunaan session untuk login, navigasi halaman, dan logout.</p>

    <?php if (session()->get('modul9_login')): ?>

        <h3>Selamat Datang, <?= esc(session()->get('modul9_username')) ?>!</h3>

        <div class="nav-modul9">
            <a href="<?= base_url('praktikum/modul9') ?>">Home</a> |
            <a href="<?= base_url('praktikum/modul9/link1') ?>">Link 1</a> |
            <a href="<?= base_url('praktikum/modul9/link2') ?>">Link 2</a> |
            <a href="<?= base_url('praktikum/modul9/link3') ?>">Link 3</a>
        </div>

        <p class="pesan-modul9">
            Anda telah berhasil login.
        </p>

        
<?php if ($halaman === 'home'): ?>

    <h3>Halaman Utama</h3>
    <p>Anda telah berhasil login ke aplikasi MyWeb Session.</p>
    <p>Selamat datang di halaman utama aplikasi saya.</p>

<?php elseif ($halaman === 'link1'): ?>

    <h3>Halaman Link 1</h3>
    <p>Ini adalah isi konten khusus untuk halaman Link 1.</p>

<?php elseif ($halaman === 'link2'): ?>

    <h3>Halaman Link 2</h3>
    <p>Ini adalah isi konten khusus untuk halaman Link 2.</p>

<?php elseif ($halaman === 'link3'): ?>

    <h3>Halaman Link 3</h3>
    <p>Ini adalah isi konten khusus untuk halaman Link 3.</p>

<?php endif; ?>

        <form action="<?= base_url('praktikum/modul9/logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn-modul9">Logout</button>
        </form>

    <?php else: ?>

        <h3>Silakan Login</h3>

        <?php if (session()->getFlashdata('pesanModul9')): ?>
            <p class="pesan-modul9">
                <?= esc(session()->getFlashdata('pesanModul9')) ?>
            </p>
        <?php endif; ?>

        <form class="form-modul9" action="<?= base_url('praktikum/modul9/login') ?>" method="post">
            <?= csrf_field() ?>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-modul9">Login</button>
        </form>

        <p><b>Contoh akun latihan:</b></p>
        <p>Ali, Bona, Charlie, Dede, atau Emon.</p>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>
