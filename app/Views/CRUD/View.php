<?php $this->extend('layout/template'); ?>
<?php $this->section('content'); ?>

<link rel="stylesheet" href="<?= base_url('assets/css/crud.css') ?>">

<div class="title">
    <h1>Data Mahasiswa</h1>
    <a href="<?= base_url('crud/tambah'); ?>"><button>Tambah Data</button></a>
</div>

<div class="table">
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Universitas</th>
            <th>No HP</th>
            <th>Action</th>
        </tr>

        <?php if (empty($mahasiswa)) : ?>
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada Data</td>
            </tr>
        <?php else : ?>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $a) : ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= esc($a['nama']); ?></td>
                    <td><?= esc($a['nim']); ?></td>
                    <td><?= esc($a['prodi']); ?></td>
                    <td><?= esc($a['universitas']); ?></td>
                    <td><?= esc($a['nomor_handphone'] ?? '-'); ?></td>

                    <td class="action">
                        <a href="<?= base_url('crud/delete/' . $a['nim']); ?>"
                           onclick="return confirm('Are you sure to delete nim <?= $a['nim']; ?>?')">
                            <button class="btn-delete">Delete</button>
                        </a>
                        <a href="<?= base_url('crud/edit/' . $a['nim']); ?>">
                            <button class="btn-update">Update</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<?php $this->endSection(); ?>