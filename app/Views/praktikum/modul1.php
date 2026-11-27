
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('modul1/style.css') ?>">

<div id="box">
    <div id="header">
        <h1>MY WEBSITE</h1>
        By Naila Fauziah | Program Studi Sistem Informasi | Institut Teknologi Mojosari
    </div>

    <div id="menubar">
        <a href="<?= base_url('praktikum/modul1') ?>" class="teksmenu">Home</a> |
        <a href="<?= base_url('praktikum/modul1') ?>" class="teksmenu">Profil</a> |
        <a href="<?= base_url('praktikum/modul1') ?>" class="teksmenu">Portofolio</a>
    </div>

    <div id="konten">
        <h2>Welcome To My WEB<br>Haii Nailafauziah</h2>

        <p>
            Salam kenal saya Naila Binti Fauziah. Saya merupakan mahasiswi
            Program Studi Sistem Informasi di Institut Teknologi Mojosari.
        </p>

        <p>
            Saat ini saya sedang mempelajari Pemrograman Web, termasuk HTML
            dan CSS. Melalui mata kuliah ini, saya belajar membuat website
            dengan tampilan yang rapi dan mudah digunakan.
        </p>

        <p>
            Saya berharap dapat terus meningkatkan kemampuan dan
            mengembangkan keterampilan di bidang teknologi informasi.
        </p>
    </div>

    <div id="footer">
        <h3>Copyright</h3>
        &copy; WEB 2026 by nailafauziah
    </div>
</div>

<?= $this->endSection() ?>
