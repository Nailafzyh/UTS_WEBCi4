
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul5 {
        box-sizing: border-box;
        width: 100%;
        padding: 35px 40px;
        margin: 20px auto;
        line-height: 1.8;
    }

    .materi-modul5 h2 {
        margin-top: 0;
        margin-bottom: 20px;
    }

    .materi-modul5 p {
        margin-bottom: 15px;
    }
</style>

<div class="materi-modul5">

    <h2>Modul 5 - Perulangan While</h2>

    <p>Contoh penggunaan perulangan while dalam PHP:</p>

    <?php
    $bil = 1;
    while ($bil <= 3) {
        echo "Nilai Sekarang adalah $bil <br>";
        $bil++;
    }
    ?>

    <br>
    <a href="<?= base_url('praktikum') ?>">Kembali ke Portofolio</a>

</div>

<?= $this->endSection() ?>
