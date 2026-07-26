<?php $this->extend('layout/template'); ?>
<?php $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/css/crud.css') ?>">

<main>
    <div class="title">
        <h1>Tambah Data Mahasiswa</h1>
    </div>
    <div class="form">
        <form action="<?= base_url('crud/tambah'); ?>" method="post">
            <div class="input">
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" value="<?= old('nim'); ?>">
            </div>
            <div class="input">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" value="<?= old('nama'); ?>">
            </div>
            <div class="input">
                <label for="prodi">Prodi</label>
                <input type="text" name="prodi" id="prodi" value="<?= old('prodi'); ?>">
            </div>
            <div class="input">
                <label for="universitas">Universitas</label>
                <input type="text" name="universitas" id="universitas" value="<?= old('universitas'); ?>">
            </div>
            <div class="input">
                <label for="nomor_handphone">Nomor Handphone</label>
                <input type="text" name="nomor_handphone" id="nomor_handphone" value="<?= old('nomor_handphone'); ?>">
            </div>
            <div class="button">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</main>

<?php $this->endSection(); ?>