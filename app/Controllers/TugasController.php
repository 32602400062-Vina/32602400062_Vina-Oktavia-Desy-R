<?php

namespace App\Controllers;

class TugasController extends BaseController
{
    // Method saat pertama kali halaman dibuka (Menampilkan Form kosong)
    public function index()
    {
        // Mengirim status 'tampilkan_hasil' => false agar form yang muncul
        return view('form_tugas', ['tampilkan_hasil' => false]);
    }

    // Method saat tombol submit POST diklik
    public function prosesForm()
    {
        // Menangkap data inputan
        $data = [
            'tampilkan_hasil' => true, // Status diubah jadi true untuk memicu tampilan hasil
            'nama'            => $this->request->getPost('nama'),
            'nim'             => $this->request->getPost('nim'),
            'kelas'           => $this->request->getPost('kelas'),
            'matakuliah'      => $this->request->getPost('matakuliah'),
            'dosen_pengampu'  => $this->request->getPost('dosen_pengampu'),
            'asisten_prak'    => $this->request->getPost('asisten_prak'),
        ];

        // Dikirim ke file view yang SAMA ('form_tugas')
        return view('form_tugas', $data);
    }
}