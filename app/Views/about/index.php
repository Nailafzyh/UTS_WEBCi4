<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container my-5">
    <div class="row align-items-center">

        <div class="col-md-5 text-center mb-4">
            <img src="<?= base_url('assets/images/Desafoto_naila2.png') ?>"
                 alt="Foto Naila"
                 class="img-fluid rounded"
                 style="max-width: 300px;">
        </div>

        <div class="col-md-7">
            <h2>About Me</h2>
            <h4>Halo, Saya Naila!</h4>

            <p>
                Saya merupakan mahasiswa Program Studi Sistem Informasi
                semester 4 di Institut Teknologi Mojosari.
            </p>

            <p>
                Website SiBar Naila merupakan website yang saya buat
                untuk menampilkan hasil praktikum dan tugas mata kuliah
                Pemrograman Web.
            </p>

            <p>
                Melalui website ini, saya belajar mengembangkan website
                menggunakan HTML, CSS, PHP, dan CodeIgniter 4.
            </p>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
