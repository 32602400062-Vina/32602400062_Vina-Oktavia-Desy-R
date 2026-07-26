<?= $this->extend('layout/v_template') ?>

<?= $this->section('content_main') ?>

<div class="profil-card">

    <div class="profil-kiri">
        <img src="<?= base_url('assets/images/Vina.jpeg') ?>" alt="Foto Profil">

        <h3>Vina Oktavia Desy Rahmawati</h3>

        <p>NIM : 32602400062</p>

        <p>Mahasiswa Teknik Informatika</p>

        <div class="sosmed">
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
    </div>

    <div class="profil-kanan">

        <h2>About Me</h2>

        <p>
            Halo! Saya Vina Oktavia Desy Rahmawati, mahasiswa Program Studi Teknik
            Informatika angkatan 2024.
        </p>

        <p>
            Saya memiliki minat dalam bidang Web Development khususnya
            Backend menggunakan PHP dan CodeIgniter 4.
        </p>

        <p>
            Saat ini saya sedang mempelajari pengembangan website berbasis MVC,
            database MySQL, serta jaringan komputer.
        </p>

    </div>

</div>

<?= $this->endSection() ?>