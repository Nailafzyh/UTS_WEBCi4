
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container my-5">
    <div class="text-center mb-5">
        <h2>Portofolio Praktikum</h2>
        <p>
            Berikut merupakan kumpulan hasil praktikum dan tugas
            Pemrograman Web yang telah saya kerjakan.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 1</h5>
                    <p class="card-text">
                        Pengenalan HTML dan dasar pembuatan halaman web.
                    </p>
                    <a href="<?= base_url('praktikum/modul1') ?>" class="btn btn-primary">
                        Lihat Tugas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 2</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 2.
                    </p>
                    <a href="<?= base_url('praktikum/modul2') ?>" class="btn btn-primary">
                        Lihat Tugas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 3</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 3.
                    </p>
                   <a href="<?= base_url('praktikum/modul3/ketiga') ?>" class="btn btn-primary">
                    Lihat Tugas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 5</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 5.
                    </p>
                    <a href="<?= base_url('praktikum/modul5/perulangan1') ?>" class="btn btn-primary">Lihat Tugas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 6</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 6.
                    </p>
                    <a href="<?= base_url('praktikum/modul6')?>" class="btn btn-primary" >Lihat Tugas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 7</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 7.
                    </p>
                    <a href="<?= base_url('praktikum/modul7') ?>" class="btn btn-primary">Lihat Tugas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 9</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 9.
                    </p>
                    <a href="<?= base_url('praktikum/modul9') ?>" class="btn btn-primary">Lihat Tugas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Modul 10</h5>
                    <p class="card-text">
                        Kumpulan latihan dan tugas Modul 10.
                    </p>
                    <a href="<?= base_url('praktikum/modul10') ?>" class="btn btn-primary">Lihat Tugas</a>
                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
