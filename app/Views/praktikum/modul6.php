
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

    .bagian-array {
        margin-top: 30px;
        margin-bottom: 30px;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .bagian-array h3 {
        margin-top: 0;
        color: #444;
    }

    .hasil-array {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
</style>

<div class="materi-modul6">

    <h2>Modul 6 - Array PHP</h2>
    <p>Materi praktikum mengenai penggunaan array dalam PHP.</p>

    <div class="bagian-array">
        <h3>1. Membuat dan Menampilkan Array</h3>

        <?php
        $kelompok1 = array("Andi", "Budi", "Chika", "David", "Erna");

        echo "Nama Kelompok 1:<br>";

        for ($i = 0; $i <= 4; $i++) {
            echo " + " . $kelompok1[$i] . "<br>";
        }

        echo "<br>";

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
    </div>

    <div class="bagian-array">
        <h3>2. Menambah, Menghapus, dan Mengurutkan Array</h3>

        <?php
        $array1 = array("Arman", "Bayu", "Feri");

        echo "Array awal ialah:<br>";

        for ($i = 0; $i < count($array1); $i++) {
            echo "Data ke " . $i . " : " . $array1[$i] . "<br>";
        }

        echo "<br>Setelah ditambahkan Herni, Gita dan Dewi menggunakan array_push():<br>";

        array_push($array1, "Herni", "Gita", "Dewi");

        for ($i = 0; $i < count($array1); $i++) {
            echo "Data ke " . $i . " : " . $array1[$i] . "<br>";
        }

        echo "<br>Setelah bagian awal array dihapus menggunakan array_shift():<br>";

        array_shift($array1);

        for ($i = 0; $i < count($array1); $i++) {
            echo "Data ke " . $i . " : " . $array1[$i] . "<br>";
        }

        echo "<br>Setelah isi array diurutkan menggunakan sort():<br>";

        sort($array1);

        for ($i = 0; $i < count($array1); $i++) {
            echo "Data ke " . $i . " : " . $array1[$i] . "<br>";
        }
        ?>
    </div>

    <div class="bagian-array">
        <h3>3. Mengurutkan Data Array dengan sort()</h3>

        <?php
        $pegawai = array("lina", "arni", "jona", "punjabi", "marcus", "marlin");

        echo "<strong>Sebelum diurutkan:</strong><br>";

        foreach ($pegawai as $data => $nama) {
            echo "$data: $nama<br>";
        }

        sort($pegawai);

        echo "<br><strong>Setelah diurutkan:</strong><br>";

        foreach ($pegawai as $data => $nama) {
            echo "$data: $nama<br>";
        }
        ?>
    </div>

    <div class="bagian-array">
        <h3>4. Tugas Array Asosiatif Data Pasien</h3>

        <p><strong>Nama:</strong> Naila Binti Fauziah</p>
        <p><strong>NIM:</strong> 202457201056</p>
        <p><strong>Prodi/Semester:</strong> Sistem Informasi (4)</p>

        <hr>

        <?php
        $pasien = [
            "Nama" => "Andi Wijaya",
            "Usia" => 40,
            "Diagnosis" => "Demam Berdarah",
            "Dokter" => "Dr. Siti Rahayu",
            "Kamar" => "A-205",
            "Biaya" => 2500000
        ];

        echo "<strong>Data Pasien</strong><br><br>";

        echo "Nama: " . $pasien["Nama"] . "<br>";
        echo "Usia: " . $pasien["Usia"] . " Tahun<br>";
        echo "Diagnosis: " . $pasien["Diagnosis"] . "<br>";
        echo "Kamar: " . $pasien["Kamar"] . "<br>";
        echo "Dokter: " . $pasien["Dokter"] . "<br>";
        echo "Biaya: " . $pasien["Biaya"] . "<br>";

        echo "<br><strong>Fungsi Pengurutan Array</strong><br>";

        $fungsi = [
            "sort()" => "sort",
            "rsort()" => "rsort",
            "asort()" => "asort",
            "arsort()" => "arsort",
            "ksort()" => "ksort",
            "krsort()" => "krsort"
        ];

        foreach ($fungsi as $judul => $namaFungsi) {
            $hasil = $pasien;
            $namaFungsi($hasil);

            echo "<br><strong>$judul</strong><br>";
            echo "<pre class='hasil-array'>";
            print_r($hasil);
            echo "</pre>";
        }

        echo "<br><strong>Fungsi Array Lainnya</strong><br>";

        $pasien_pop = $pasien;
        array_pop($pasien_pop);

        echo "<br><strong>1. array_pop() - Menghapus data terakhir:</strong><br>";
        echo "<pre class='hasil-array'>";
        print_r($pasien_pop);
        echo "</pre>";

        $pasien_balik = array_reverse($pasien);

        echo "<br><strong>2. array_reverse() - Membalik urutan array:</strong><br>";
        echo "<pre class='hasil-array'>";
        print_r($pasien_balik);
        echo "</pre>";

        $pasien_unik = array_unique($pasien);

        echo "<br><strong>3. array_unique() - Menghapus data duplikat:</strong><br>";
        echo "<pre class='hasil-array'>";
        print_r($pasien_unik);
        echo "</pre>";

        $pasien_flip = array_flip($pasien);

        echo "<br><strong>4. array_flip() - Menukar key dan value:</strong><br>";
        echo "<pre class='hasil-array'>";
        print_r($pasien_flip);
        echo "</pre>";

        $total = array_sum($pasien);

        echo "<br><strong>5. array_sum() - Total nilai angka dalam array:</strong><br>";
        echo $total;
        ?>
    </div>

    <a href="<?= base_url('praktikum') ?>">Kembali ke Portofolio</a>

</div>

<?= $this->endSection() ?>
