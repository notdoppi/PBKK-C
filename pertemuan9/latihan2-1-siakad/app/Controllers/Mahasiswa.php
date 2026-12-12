<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\ProdiModel;

class Mahasiswa extends BaseController
{
    public function index(): string
    {
        return view('mahasiswa/index', [
            'title'     => 'Data Mahasiswa — SIAKAD',
            'mahasiswa' => (new MahasiswaModel())->getWithProdi(),
            'prodi'     => (new ProdiModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['nim' => 'required', 'nama_lengkap' => 'required', 'email' => 'required|valid_email', 'id_prodi' => 'required|numeric'])) {
            return redirect()->back()->with('error', 'NIM, Nama Lengkap, Email, dan Prodi wajib diisi.');
        }

        (new MahasiswaModel())->insert([
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama_lengkap'  => trim((string) $this->request->getPost('nama_lengkap')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'email'         => trim((string) $this->request->getPost('email')),
            'telepon'       => trim((string) $this->request->getPost('telepon')),
            'tempat_lahir'  => trim((string) $this->request->getPost('tempat_lahir')),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir') ?: null,
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin') ?: 'Laki-laki',
            'id_prodi'      => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new MahasiswaModel())->update($id, [
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama_lengkap'  => trim((string) $this->request->getPost('nama_lengkap')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'email'         => trim((string) $this->request->getPost('email')),
            'telepon'       => trim((string) $this->request->getPost('telepon')),
            'tempat_lahir'  => trim((string) $this->request->getPost('tempat_lahir')),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir') ?: null,
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin') ?: 'Laki-laki',
            'id_prodi'      => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new MahasiswaModel())->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
