<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portofolio Saya</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/tugas4.css') ?>">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<body>

<header>
    <h1>Portofolio Mahasiswa</h1>
    
</header>

<nav>
    <a href="<?= base_url('/profil') ?>">
        <i class="fa-solid fa-user"></i> Profil Singkat
    </a>

    <a href="<?= base_url('/skill') ?>">
        <i class="fa-solid fa-code"></i> Pengalaman & Skill
    </a>
</nav>

<main>
    <?= $this->renderSection('content_main') ?>
</main>

<footer>
    <p>&copy; <?= date('Y') ?> | Praktikum Web Programming CI4.</p>
</footer>

</body>
</html>