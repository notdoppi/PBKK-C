<?php

namespace App\Controllers;

use App\Models\JurusanModel;

class Jurusan extends BaseController
{
    public function index(): string
    {
        return view('jurusan/index', [
            'title'   => 'Data Jurusan / Fakultas — SIAKAD',
            'jurusan' => (new JurusanModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['kode_jurusan' => 'required', 'nama_jurusan' => 'required'])) {
            return redirect()->back()->with('error', 'Kode dan Nama Jurusan wajib diisi.');
        }

        (new JurusanModel())->insert([
            'kode_jurusan' => strtoupper(trim((string) $this->request->getPost('kode_jurusan'))),
            'nama_jurusan' => trim((string) $this->request->getPost('nama_jurusan')),
        ]);
        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new JurusanModel())->update($id, [
            'kode_jurusan' => strtoupper(trim((string) $this->request->getPost('kode_jurusan'))),
            'nama_jurusan' => trim((string) $this->request->getPost('nama_jurusan')),
        ]);
        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new JurusanModel())->delete($id);
        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil dihapus.');
    }
}
