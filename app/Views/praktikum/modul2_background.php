
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-background {
        padding: 20px;
        color: #333;
    }

    .materi-background h1 {
        color: #333;
        margin-bottom: 10px;
    }

    .materi-background h2 {
        margin-top: 25px;
        color: #444;
    }

    .materi-background p {
        line-height: 1.6;
    }

    .bg-clr-hec {
        background-color: #b0c4de;
        margin: 20px;
        padding: 10px;
    }

    .bg-clr-rgb {
        background-color: rgb(255,182,193);
        margin: 20px;
        padding: 10px;
    }

    .bg-image {
        background-image: url('<?= base_url('modul2/Desafoto_naila2.png') ?>');
        background-color: #cccccc;
        padding: 30px;
        margin: 10px 0;
        background-size: 200px;
    }

    .bg-repeat-x,
    .bg-repeat-y,
    .bg-no-repeat,
    .bg-fixed,
    .bg-scroll,
    .bg-pos-center,
    .bg-pos-right-top,
    .bg-pos-left-bottom {
        background-image: url('<?= base_url('modul2/Desafoto_naila2.png') ?>');
        background-color: #eeeeee;
        padding: 20px;
        margin: 10px 0;
        height: 150px;
        border: 1px solid #ccc;
    }

    .bg-repeat-x {
        background-repeat: repeat-x;
    }

    .bg-repeat-y {
        background-repeat: repeat-y;
    }

    .bg-no-repeat {
        background-repeat: no-repeat;
    }

    .bg-fixed {
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .bg-scroll {
        background-repeat: no-repeat;
        background-attachment: scroll;
    }

    .bg-pos-center {
        background-repeat: no-repeat;
        background-position: center;
    }

    .bg-pos-right-top {
        background-repeat: no-repeat;
        background-position: right top;
    }

    .bg-pos-left-bottom {
        background-repeat: no-repeat;
        background-position: left bottom;
    }

    .tombol-kembali {
        display: inline-block;
        margin: 20px 0;
        padding: 10px 18px;
        background: #e6e6fa;
        color: #333;
        text-decoration: none;
        border-radius: 5px;
    }
</style>

<div class="materi-background">

    <h1>Praktikum Background</h1>
    <p>Ada macam-macam properti background dalam CSS.</p>

    <h2>1. Background Color</h2>
    <p>Digunakan untuk menentukan warna background pada sebuah elemen.</p>

    <div class="bg-clr-hec">
        Contoh Background Color menggunakan kode HEX #b0c4de.
    </div>

    <div class="bg-clr-rgb">
        Contoh Background Color menggunakan RGB.
    </div>

    <h2>2. Background Image</h2>
    <p>Digunakan untuk menentukan background yang berupa gambar.</p>

    <div class="bg-image">
        Contoh penggunaan gambar sebagai background.
    </div>

    <h2>3. Background Repeat</h2>
    <p>Background Repeat digunakan untuk mengatur pengulangan gambar.</p>

    <p><b>Repeat-x:</b> gambar berulang secara horizontal.</p>
    <div class="bg-repeat-x"></div>

    <p><b>Repeat-y:</b> gambar berulang secara vertikal.</p>
    <div class="bg-repeat-y"></div>

    <p><b>No-repeat:</b> gambar hanya muncul satu kali.</p>
    <div class="bg-no-repeat"></div>

    <h2>4. Background Attachment</h2>
    <p>Menentukan apakah gambar background ikut bergerak ketika halaman di-scroll.</p>

    <p><b>Fixed:</b> background tetap pada posisinya.</p>
    <div class="bg-fixed"></div>

    <p><b>Scroll:</b> background mengikuti elemen ketika halaman di-scroll.</p>
    <div class="bg-scroll"></div>

    <h2>5. Background Position</h2>
    <p>Digunakan untuk menentukan posisi gambar background.</p>

    <p><b>Center:</b> gambar berada di tengah.</p>
    <div class="bg-pos-center"></div>

    <p><b>Right Top:</b> gambar berada di kanan atas.</p>
    <div class="bg-pos-right-top"></div>

    <p><b>Left Bottom:</b> gambar berada di kiri bawah.</p>
    <div class="bg-pos-left-bottom"></div>

    <a href="<?= base_url('praktikum/modul2') ?>" class="tombol-kembali">
        Kembali ke Modul 2
    </a>

</div>

<?= $this->endSection() ?>
