<?= $this->extend('layout/v_template') ?>

<?= $this->section('content_main') ?>

<h2>Pengalaman & Skill</h2>
<hr>

<p>
    Berikut adalah beberapa keahlian teknis dan pengalaman proyek yang telah saya pelajari selama masa studi:
</p>

<h3>Keahlian Teknis (Skills)</h3>

<ul>
    <li><strong>Bahasa Pemrograman:</strong> PHP, JavaScript, HTML5, CSS3</li>
    <li><strong>Framework & Library:</strong> CodeIgniter 4, Bootstrap 5</li>
    <li><strong>Database:</strong> MySQL / MariaDB</li>
    <li><strong>Tools:</strong> Git & GitHub, Visual Studio Code, XAMPP</li>
</ul>

<h3>Pengalaman Proyek / Praktikum</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Proyek / Aktivitas</th>
            <th>Teknologi</th>
            <th>Deskripsi Singkat</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>1</td>
            <td>Desain Landing Page Toko Online</td>
            <td>HTML5 & CSS3</td>
            <td>Membuat struktur halaman utama toko online responsif menggunakan CSS Grid dan Flexbox.</td>
        </tr>

        <tr>
            <td>2</td>
            <td>Sistem Informasi Data Mahasiswa</td>
            <td>PHP Native & MySQL</td>
            <td>Mengembangkan aplikasi CRUD (Create, Read, Update, Delete) sederhana untuk manajemen data.</td>
        </tr>
    </tbody>
</table>

<?= $this->endSection() ?>