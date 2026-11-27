<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .form-edit-user {
        max-width: 450px;
        margin: 30px auto;
        padding: 30px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 10px;
    }

    .form-edit-user h2 {
        text-align: center;
    }

    .form-edit-user input {
        width: 100%;
        padding: 10px;
        margin: 8px 0 15px;
        box-sizing: border-box;
    }

    .btn-edit-user {
        display: inline-block;
        padding: 10px 15px;
        background: #445fdb;
        color: #333;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<div class="form-edit-user">

    <h2>Edit Data User</h2>

    <form action="<?= base_url('praktikum/modul10/update') ?>" method="post">
        <?= csrf_field() ?>

        <input type="hidden" name="id_user" value="<?= esc($user['id_user']) ?>">

        <label>ID User</label>
        <input type="text" value="<?= esc($user['id_user']) ?>" disabled>

        <label>Username</label>
        <input type="text" name="username" value="<?= esc($user['username']) ?>" maxlength="10" required>

        <label>Password</label>
        <input type="password" name="password" value="<?= esc($user['password']) ?>" maxlength="10" required>

        <button type="submit" class="btn-edit-user">Simpan Perubahan</button>

        <a href="<?= base_url('praktikum/modul10') ?>" class="btn-edit-user">Kembali</a>
    </form>

</div>

<?= $this->endSection() ?>
