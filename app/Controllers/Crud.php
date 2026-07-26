<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Crud extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }

    public function index()
    {
        $data = ['mahasiswa' => $this->db->findAll()];
        return view('CRUD/View', $data);
    }

    public function tambah()
    {
        if (strtolower($this->request->getMethod()) === 'post') {
            $data = [
                'nim'             => $this->request->getPost('nim'),
                'nama'            => $this->request->getPost('nama'),
                'prodi'           => $this->request->getPost('prodi'),
                'universitas'     => $this->request->getPost('universitas'),
                'nomor_handphone' => $this->request->getPost('nomor_handphone'),
            ];

            $this->db->insert($data);

            return redirect()->to('/crud')->with('message', 'Data berhasil ditambahkan.');
        }

        return view('CRUD/Upload');
    }

    public function edit($nim = null): RedirectResponse|string
    {
        if ($nim == null) {
            return redirect()->to('/crud');
        }

        $mahasiswa = $this->db->find($nim);

        if (!$mahasiswa) {
            return redirect()->to('/crud')->with('error', 'Data tidak ditemukan.');
        }

        return view('CRUD/Edit', ['edit' => $mahasiswa]);
    }

    public function update(): RedirectResponse
    {
        $oldNim = $this->request->getPost('old_nim');
        $newNim = $this->request->getPost('nim');

        $data = [
            'nim'             => $newNim,
            'nama'            => $this->request->getPost('nama'),
            'prodi'           => $this->request->getPost('prodi'),
            'universitas'     => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ];

        $result = $this->db->update($oldNim, $data);

        // Debug sementara: kalau gagal, tampilkan errornya biar ketahuan
        if (!$result) {
            dd($this->db->errors(), $data, $oldNim);
        }

        return redirect()->to('/crud')->with('message', 'Data berhasil diupdate.');
    }

    public function delete($nim = null): RedirectResponse
    {
        if ($nim == null) {
            return redirect()->to('/crud');
        }

        $mahasiswa = $this->db->find($nim);

        if (!$mahasiswa) {
            return redirect()->to('/crud')->with('error', 'Data tidak ditemukan.');
        }

        $this->db->delete($nim);

        return redirect()->to('/crud')->with('message', 'Data berhasil dihapus.');
    }
}