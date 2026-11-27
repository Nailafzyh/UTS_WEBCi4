
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul6 {
        box-sizing: border-box;
        width: 100%;
        padding: 35px 40px;
        margin: 20px auto;
        line-height: 1.8;
    }

    .materi-modul6 h2 {
        margin-top: 0;
        margin-bottom: 20px;
    }
</style>

<div class="materi-modul6">

    <h2>Modul 6 - Array PHP</h2>

    <p>Contoh penggunaan array dalam PHP:</p>

    <?php
    $kelompok1 = array("Andi", "Budi", "Chika", "David", "Erna");

    echo "Nama Kelompok 1:<br>";

    for ($i = 0; $i <= 4; $i++) {
        echo " + " . $kelompok1[$i] . "<br>";
    }

    echo "<br><br>";

    $kelompok2[] = "Fera";
    $kelompok2[] = "Gani";
    $kelompok2[] = "Hery";
    $kelompok2[] = "Intan";
    $kelompok2[] = "Jaka";

    echo "Nama Kelompok 2:<br>";

    for ($i = 0; $i <= 4; $i++) {
        echo " + " . $kelompok2[$i] . "<br>";
    }
    ?>

    <br>
    <a href="<?= base_url('praktikum') ?>">Kembali ke Portofolio</a>

</div>

<?= $this->endSection() ?>
