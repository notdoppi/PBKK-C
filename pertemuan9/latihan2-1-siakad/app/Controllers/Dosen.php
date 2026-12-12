<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\ProdiModel;

class Dosen extends BaseController
{
    public function index(): string
    {
        return view('dosen/index', [
            'title' => 'Data Dosen — SIAKAD',
            'dosen' => (new DosenModel())->getWithProdi(),
            'prodi' => (new ProdiModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['nidn' => 'required', 'nama_dosen' => 'required', 'email' => 'required|valid_email', 'id_prodi' => 'required|numeric'])) {
            return redirect()->back()->with('error', 'NIDN, Nama Dosen, Email, dan Prodi wajib diisi dengan benar.');
        }

        (new DosenModel())->insert([
            'nidn'          => trim((string) $this->request->getPost('nidn')),
            'nama_dosen'    => trim((string) $this->request->getPost('nama_dosen')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin') ?: 'Laki-laki',
            'email'         => trim((string) $this->request->getPost('email')),
            'telp'          => trim((string) $this->request->getPost('telp')),
            'id_prodi'      => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new DosenModel())->update($id, [
            'nidn'          => trim((string) $this->request->getPost('nidn')),
            'nama_dosen'    => trim((string) $this->request->getPost('nama_dosen')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin') ?: 'Laki-laki',
            'email'         => trim((string) $this->request->getPost('email')),
            'telp'          => trim((string) $this->request->getPost('telp')),
            'id_prodi'      => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new DosenModel())->delete($id);
        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil dihapus.');
    }
}
