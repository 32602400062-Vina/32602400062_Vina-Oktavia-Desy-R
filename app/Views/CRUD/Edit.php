<?php $this->extend('layout/template'); ?>
<?php $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/css/crud.css') ?>">

<main>
    <div class="title">
        <h1>Edit Data Mahasiswa</h1>
    </div>
    <div class="form">
        <form action="<?= base_url('crud/update'); ?>" method="post">

        <input type="hidden" name="old_nim" value="<?= $edit['nim']; ?>">

        <label>NIM</label>
        <input type="text" name="nim" value="<?= $edit['nim']; ?>"><br>

        <label>Nama</label>
        <input type="text" name="nama" value="<?= $edit['nama']; ?>"><br>

        <label>Prodi</label>
        <input type="text" name="prodi" value="<?= $edit['prodi']; ?>"><br>

        <label>Universitas</label>
        <input type="text" name="universitas" value="<?= $edit['universitas']; ?>"><br>

        <label>No HP</label>
        <input type="text" name="nomor_handphone" value="<?= $edit['nomor_handphone']; ?>"><br>

        <button type="submit">Update</button>
    </form>
    </div>
</main>

<?php $this->endSection(); ?>