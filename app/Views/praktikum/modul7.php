
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul7 {
        max-width: 1000px;
        margin: 20px auto;
        padding: 35px 40px;
        line-height: 1.8;
    }

    .bagian-modul7 {
        background: #fff;
        border: 1px solid #b3aeae;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .bagian-modul7 h3 {
        margin-top: 0;
        color: #333;
    }

    .bagian-modul7 input[type="text"],
    .bagian-modul7 input[type="password"],
    .bagian-modul7 input[type="date"],
    .bagian-modul7 select,
    .bagian-modul7 textarea {
        padding: 8px;
        border: 1px solid #4d79e8;
        border-radius: 5px;
        max-width: 100%;
    }

    .bagian-modul7 button {
        background: #f197e4;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    .hasil-modul7 {
        background: #f5f5f5;
        padding: 15px;
        margin-top: 15px;
        border-radius: 6px;
    }
</style>

<div class="materi-modul7">

    <h2>Modul 7 - Form PHP</h2>
    <p>Materi praktikum mengenai penggunaan form, pengolahan input, dan proses login dalam PHP.</p>

    <div class="bagian-modul7">
        <h3>1. Form Biodata</h3>

        <form action="<?= base_url('praktikum/modul7/biodata') ?>"
              method="POST" enctype="multipart/form-data">

            <?= csrf_field() ?>

            <p>Nama:
                <input type="text" name="nama" required>
            </p>

            <p>Tempat:
                <input type="text" name="tempat" required>
            </p>

            <p>Tanggal lahir:
                <input type="date" name="tanggal_lahir" required>
            </p>

            <p>Jenis kelamin:</p>
            <label><input type="radio" name="JK" value="Laki-laki" required> Laki-laki</label><br>
            <label><input type="radio" name="JK" value="Perempuan"> Perempuan</label>

            <p>Agama:
                <select name="agama">
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindhu">Hindhu</option>
                </select>
            </p>

            <p>Alamat:</p>
            <textarea name="alamat" rows="3" required></textarea>

            <p>Hobi:</p>
            <label><input type="checkbox" name="hobi[]" value="Bernyanyi"> Bernyanyi</label><br>
            <label><input type="checkbox" name="hobi[]" value="Bersepeda"> Bersepeda</label><br>
            <label><input type="checkbox" name="hobi[]" value="Menggambar"> Menggambar</label><br>
            <label><input type="checkbox" name="hobi[]" value="Game"> Game</label>

            <p>Masukkan Foto:
                <input type="file" name="file" accept="image/*">
            </p>

            <button type="submit">Kirim Biodata</button>
        </form>

        <?php if (!empty($hasilBiodata)): ?>
            <div class="hasil-modul7">
                <h4>Hasil Biodata</h4>
                <?php foreach ($hasilBiodata as $label => $nilai): ?>
                    <?php if ($label !== 'Hobi'): ?>
                        <p><strong><?= esc($label) ?>:</strong> <?= esc($nilai) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>

                <p><strong>Hobi:</strong></p>
                <?php foreach (($hasilBiodata['Hobi'] ?? []) as $hobi): ?>
                    <p>- <?= esc($hobi) ?></p>
                <?php endforeach; ?>

                <?php if (!empty($foto)): ?>
                    <p><strong>Foto yang diunggah:</strong></p>
                    <img src="<?= base_url($foto) ?>" width="150" alt="Foto biodata">
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bagian-modul7">
        <h3>2. Form Input Text</h3>

        <form action="<?= base_url('praktikum/modul7/proses-text') ?>" method="POST">
            <?= csrf_field() ?>

            <p>Nama:
                <input type="text" name="nama" required>
            </p>

            <p>NIM:
                <input type="text" name="nim" required>
            </p>

            <button type="submit">Tampil</button>
        </form>

        <?php if (!empty($hasilText)): ?>
            <div class="hasil-modul7">
                <h4>Hasil Input</h4>
                <p>NIM: <?= esc($hasilText['nim']) ?></p>
                <p>Nama: <?= esc($hasilText['nama']) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="bagian-modul7">
        <h3>3. Form Login</h3>

        <form action="<?= base_url('praktikum/modul7/login') ?>" method="POST">
            <?= csrf_field() ?>

            <p>Username:
                <input type="text" name="username" placeholder="Masukkan Username" required>
            </p>

            <p>Password:
                <input type="password" name="password" placeholder="Masukkan Password" required>
            </p>

            <button type="submit">Login</button>
            <button type="reset" style="background:#999;">Reset</button>
        </form>

        <?php if (!empty($pesanLogin)): ?>
            <div class="hasil-modul7">
                <?= esc($pesanLogin) ?>
            </div>
        <?php endif; ?>
    </div>

    <p><a href="<?= base_url('praktikum') ?>">Kembali ke Portofolio</a></p>

</div>

<?= $this->endSection() ?>
