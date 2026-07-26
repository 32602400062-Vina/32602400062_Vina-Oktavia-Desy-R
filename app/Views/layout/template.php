<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/crud.css'); ?>">
</head>
<body>

<header>
    <table>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td>Vina Oktavia Desy Rahmawati / TIF B / Web Programming</td>
        </tr>

        <tr>
            <td>NIM</td>
            <td>:</td>
            <td>32602400062</td>
        </tr>
    </table>
</header>

<main>

<?php if(session()->getFlashdata('message')) : ?>
    <div class="alert-success">
        <?= session()->getFlashdata('message'); ?>
    </div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')) : ?>
    <div class="alert-danger">
        <?= session()->getFlashdata('error'); ?>
    </div>
<?php endif; ?>

<?php if(session()->getFlashdata('errors')) : ?>
<div class="alert-danger">
    <ul>
        <?php foreach(session()->getFlashdata('errors') as $error) : ?>
            <li><?= $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?= $this->renderSection('content'); ?>

</main>

</body>
</html>