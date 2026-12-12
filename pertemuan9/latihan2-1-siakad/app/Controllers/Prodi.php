<?php

namespace App\Controllers;

use App\Models\JurusanModel;
use App\Models\ProdiModel;

class Prodi extends BaseController
{
    public function index(): string
    {
        return view('prodi/index', [
            'title'   => 'Program Studi — SIAKAD',
            'prodi'   => (new ProdiModel())->getWithJurusan(),
            'jurusan' => (new JurusanModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['kode_prodi' => 'required', 'nama_prodi' => 'required', 'id_jurusan' => 'required|numeric'])) {
            return redirect()->back()->with('error', 'Semua field Program Studi wajib diisi.');
        }

        (new ProdiModel())->insert([
            'kode_prodi' => strtoupper(trim((string) $this->request->getPost('kode_prodi'))),
            'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
            'id_jurusan' => (int) $this->request->getPost('id_jurusan'),
        ]);
        return redirect()->to('/prodi')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new ProdiModel())->update($id, [
            'kode_prodi' => strtoupper(trim((string) $this->request->getPost('kode_prodi'))),
            'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
            'id_jurusan' => (int) $this->request->getPost('id_jurusan'),
        ]);
        return redirect()->to('/prodi')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new ProdiModel())->delete($id);
        return redirect()->to('/prodi')->with('success', 'Program studi berhasil dihapus.');
    }
}
