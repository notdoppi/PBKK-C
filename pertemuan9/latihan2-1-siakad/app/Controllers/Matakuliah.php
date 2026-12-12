<?php

namespace App\Controllers;

use App\Models\MatakuliahModel;
use App\Models\ProdiModel;

class Matakuliah extends BaseController
{
    public function index(): string
    {
        return view('matakuliah/index', [
            'title'      => 'Mata Kuliah — SIAKAD',
            'matakuliah' => (new MatakuliahModel())->getWithProdi(),
            'prodi'      => (new ProdiModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'kode_matakuliah' => 'required',
            'nama_matakuliah' => 'required',
            'sks'             => 'required|numeric',
            'semester'        => 'required|numeric',
            'id_prodi'        => 'required|numeric',
        ])) {
            return redirect()->back()->with('error', 'Semua field Mata Kuliah wajib diisi.');
        }

        (new MatakuliahModel())->insert([
            'kode_matakuliah' => strtoupper(trim((string) $this->request->getPost('kode_matakuliah'))),
            'nama_matakuliah' => trim((string) $this->request->getPost('nama_matakuliah')),
            'sks'             => (int) $this->request->getPost('sks'),
            'semester'        => (int) $this->request->getPost('semester'),
            'id_prodi'        => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/matakuliah')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new MatakuliahModel())->update($id, [
            'kode_matakuliah' => strtoupper(trim((string) $this->request->getPost('kode_matakuliah'))),
            'nama_matakuliah' => trim((string) $this->request->getPost('nama_matakuliah')),
            'sks'             => (int) $this->request->getPost('sks'),
            'semester'        => (int) $this->request->getPost('semester'),
            'id_prodi'        => (int) $this->request->getPost('id_prodi'),
        ]);
        return redirect()->to('/matakuliah')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new MatakuliahModel())->delete($id);
        return redirect()->to('/matakuliah')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
