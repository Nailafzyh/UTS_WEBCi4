<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .materi-modul10 {
        max-width: 900px;
        margin: 25px auto;
        padding: 30px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 10px;
        line-height: 1.8;
    }

    .materi-modul10 h2 {
        text-align: center;
    }

    .tabel-user {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .tabel-user th,
    .tabel-user td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    .tabel-user th {
        background: #d77c8b;
    }

    .form-user input {
        padding: 8px;
        margin: 5px;
    }

    .btn-user {
        display: inline-block;
        padding: 8px 12px;
        background: #ffc0cb;
        color: #333;
        text-decoration: none;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn-edit {
    background: #4f90df;
    color: white;
}

.btn-hapus {
    background: #d82222;
    color: white;
}


.btn-simpan {
    background: #1fc242;
    color: white;
}

    .pesan-user {
        padding: 10px;
        background: #f5a5bf;
        margin: 15px 0;
    }
</style>

<div class="materi-modul10">

    <h2>Modul 10 - CRUD Data User</h2>
    <p>Latihan mengelola data user menggunakan CodeIgniter 4 dan database MySQL.</p>

    <?php if (!empty($pesan)): ?>
        <div class="pesan-user">
            <?= esc($pesan) ?>
        </div>
    <?php endif; ?>

    <h3>Tambah Data User</h3>

    <form class="form-user" action="<?= base_url('praktikum/modul10/tambah') ?>" method="post">
        <?= csrf_field() ?>

        <p>ID User otomatis.</p>
        <input type="text" name="username" placeholder="Username" maxlength="10" required>
        <input type="password" name="password" placeholder="Password" maxlength="10" required>

        <button type="submit" class="btn-user btn-simpan">Simpan</button>
    </form>

    <h3>Data User</h3>

    <table class="tabel-user">
        <tr>
            <th>ID User</th>
            <th>Username</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['id_user']) ?></td>
                    <td><?= esc($user['username']) ?></td>
                    <td><?= esc($user['password']) ?></td>
                    <td>
                        <a class="btn-user btn-edit" href="<?= base_url('praktikum/modul10/edit/' . $user['id_user']) ?>">Edit</a>

                        <form action="<?= base_url('praktikum/modul10/hapus/' . $user['id_user']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-user btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Belum ada data user.</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

<?= $this->endSection() ?>
