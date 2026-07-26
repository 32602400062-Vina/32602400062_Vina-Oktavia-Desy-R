<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Praktikum</title>
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-hover: #3a0ca3;
            --success-color: #2ec4b6;
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-main: #2b2d42;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: var(--card-bg);
            width: 100%;
            max-width: 550px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .success-badge {
            background-color: rgba(46, 196, 182, 0.15);
            color: #0fa3b1;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h2 {
            font-size: 24px;
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #475569;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
        }

        .btn-submit {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        /* Style Tabel Hasil */
        .result-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .result-table tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .result-table td {
            padding: 14px 0;
            font-size: 15px;
        }

        .result-table td.label {
            color: var(--text-muted);
            font-weight: 500;
            width: 40%;
        }

        .result-table td.value {
            color: var(--text-main);
            font-weight: 600;
            text-align: right;
        }

        .btn-back {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: #f1f5f9;
            color: #475569;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <?php if (!$tampilkan_hasil) : ?>
            
            <div class="header">
                <h2>Form Data Praktikum</h2>
                <p>Lengkapi komponen data modul di bawah ini dengan benar</p>
            </div>
            
            <form action="<?= site_url('tugas-submit') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" name="nim" id="nim" placeholder="Masukkan NIM Anda" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" name="kelas" id="kelas" placeholder="Contoh: TI-4B" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="matakuliah">Mata Kuliah</label>
                    <input type="text" name="matakuliah" id="matakuliah" placeholder="Contoh: Web Programming" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="dosen_pengampu">Dosen Pengampu</label>
                    <input type="text" name="dosen_pengampu" id="dosen_pengampu" placeholder="Nama dosen pengampu" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="asisten_prak">Asisten Praktikum</label>
                    <input type="text" name="asisten_prak" id="asisten_prak" placeholder="Nama asisten praktikum" required autocomplete="off">
                </div>

                <button type="submit" class="btn-submit">Simpan & Kirim Data (POST)</button>
            </form>

        <?php else : ?>
            
            <div class="success-badge">✓ Berhasil Dikirim via POST</div>
            
            <div class="header">
                <h2>Ringkasan Data</h2>
                <p>Berikut rincian data praktikum yang Anda kirimkan</p>
            </div>

            <table class="result-table">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="value"><?= esc($nama) ?></td>
                </tr>
                <tr>
                    <td class="label">NIM</td>
                    <td class="value"><?= esc($nim) ?></td>
                </tr>
                <tr>
                    <td class="label">Kelas</td>
                    <td class="value"><?= esc($kelas) ?></td>
                </tr>
                <tr>
                    <td class="label">Mata Kuliah</td>
                    <td class="value"><?= esc($matakuliah) ?></td>
                </tr>
                <tr>
                    <td class="label">Dosen Pengampu</td>
                    <td class="value"><?= esc($dosen_pengampu) ?></td>
                </tr>
                <tr>
                    <td class="label">Asisten Praktikum</td>
                    <td class="value"><?= esc($asisten_prak) ?></td>
                </tr>
            </table>

            <a href="<?= site_url('tugas-form') ?>" class="btn-back">Kembali ke Form Input</a>

        <?php endif; ?>

    </div>

</body>
</html>

