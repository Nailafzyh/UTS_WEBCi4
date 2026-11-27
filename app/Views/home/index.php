
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div id="carouselSiBar" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselSiBar" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselSiBar" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselSiBar" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="<?= base_url('assets/images/Hal1.png') ?>" class="d-block w-100" alt="Slide 1">
        </div>
        <div class="carousel-item">
            <img src="<?= base_url('assets/images/Hal2.png') ?>" class="d-block w-100" alt="Slide 2">
        </div>
        <div class="carousel-item">
            <img src="<?= base_url('assets/images/Hal3.png') ?>" class="d-block w-100" alt="Slide 3">
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselSiBar" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselSiBar" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- About Me -->
<section class="container my-5" id="about">
    <div class="text-center">
        <h2>Halo, Saya Naila!</h2>
        <p>
            Saya merupakan mahasiswa semester 4 Program Studi Sistem Informasi.
            Website ini dibuat sebagai bagian dari Ujian Tengah Semester
            Praktikum Pemrograman Web.
        </p>
        <p>
            Melalui website ini, saya menampilkan hasil praktikum dan tugas
            yang telah saya kerjakan selama mengikuti perkuliahan.
        </p>
    </div>
</section>

<!-- Portofolio -->
<section class="container my-5">
    <h2 class="text-center mb-4">Portofolio Praktikum</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100">
                <img src="<?= base_url('assets/images/Desafoto_naila2.png') ?>"
                     class="card-img-top" alt="Portofolio Naila">
                <div class="card-body">
                    <h5 class="card-title">Portofolio Me</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas praktikum pemrograman web.
                    </p>
                    <a href="<?= base_url('praktikum') ?>" class="btn btn-primary">
                        Lihat Portofolio
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <img src="<?= base_url('assets/images/modul7.png') ?>"
                     class="card-img-top" alt="Tugas Modul 7">
                <div class="card-body">
                    <h5 class="card-title">Tugas Modul 7</h5>
                    <p class="card-text">
                        Hasil latihan form pada Modul 7.
                    </p>
                    <a href="<?= base_url('praktikum/modul7') ?>" class="btn btn-primary">
                        Lihat Tugas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <img src="<?= base_url('assets/images/loogin.png') ?>"
                     class="card-img-top" alt="Login">
                <div class="card-body">
                    <h5 class="card-title">Form Login</h5>
                    <p class="card-text">
                        Tampilan halaman login dari tugas Modul 7.
                    </p>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">
                        Lihat Login
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
