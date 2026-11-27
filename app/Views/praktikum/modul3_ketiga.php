
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul3 {
        box-sizing: border-box;
        width: 100%;
        padding: 35px 40px;
        margin: 20px auto;
        line-height: 1.8;
    }

    .materi-modul3 h2 {
        margin-top: 0;
        margin-bottom: 20px;
    }

    .materi-modul3 p {
        margin-bottom: 15px;
    }
</style>

<div class="materi-modul3">

    <h2>Modul 3 - Variabel dan Operator Aritmatika PHP</h2>

    <p>Contoh penggunaan variabel dan operasi aritmatika dalam PHP:</p>

    <?php
    $a = "5";
    $b = "2.5";
    $komentar = "selamat Datang ";

    echo "Nilai variabel a adalah = $a <br>";
    echo "Nilai variabel b adalah = $b <br>";
    echo "Nilai variabel komentar adalah = $komentar <br>";

    $tambah = $a + $b;
    $kurang = $a - $b;
    $kali = $a * $b;
    $bagi = $a / $b;

    echo "<br>Hasil penjumlahan a dan b adalah = $tambah <br>";
    echo "Hasil pengurangan a dan b adalah = $kurang <br>";
    echo "Hasil perkalian a dan b adalah = $kali <br>";
    echo "Hasil pembagian a dan b adalah = $bagi <br>";

    $nama = "NAILA";
    $garis = "===========================================";

    echo "<p>$garis<br>";
    echo $komentar . "Di Lab " . $nama;
    echo "<br>Selamat Belajar Pemograman Web<br>";
    echo "$garis</p>";
    ?>

    <br>
    <a href="<?= base_url('praktikum') ?>">Kembali ke Portofolio</a>

</div>

<?= $this->endSection() ?>
