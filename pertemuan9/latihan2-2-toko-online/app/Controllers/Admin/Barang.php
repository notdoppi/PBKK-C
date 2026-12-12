<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BarangModel;

class Barang extends BaseController
{
    public function index(): string
    {
        return view('admin/barang/index', [
            'title'        => 'Data Barang — Admin Toko Online',
            'barang'       => (new BarangModel())->orderBy('id_brg', 'DESC')->findAll(),
            'kategoriList' => BarangModel::KATEGORI_LIST,
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'nama_brg'   => 'required',
            'kategori'   => 'required',
            'harga'      => 'required|numeric',
            'stok'       => 'required|numeric',
            'keterangan' => 'required',
        ])) {
            return redirect()->back()->with('error', 'Semua field barang wajib diisi.');
        }

        $gambar = 'default.svg';
        $file   = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $gambar = $file->getRandomName();
            $file->move(FCPATH . 'uploads/barang', $gambar);
        }

        (new BarangModel())->insert([
            'nama_brg'   => trim((string) $this->request->getPost('nama_brg')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'kategori'   => $this->request->getPost('kategori'),
            'harga'      => (int) $this->request->getPost('harga'),
            'stok'       => (int) $this->request->getPost('stok'),
            'gambar'     => $gambar,
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $barang = (new BarangModel())->find($id);
        if (! $barang) {
            return redirect()->to('/admin/barang')->with('error', 'Barang tidak ditemukan.');
        }

        return view('admin/barang/edit', [
            'title'        => 'Edit Barang — Admin Toko Online',
            'barang'       => $barang,
            'kategoriList' => BarangModel::KATEGORI_LIST,
        ]);
    }

    public function update(int $id)
    {
        $model  = new BarangModel();
        $barang = $model->find($id);
        if (! $barang) {
            return redirect()->to('/admin/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $gambar = $barang['gambar'];
        $file   = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $gambar = $file->getRandomName();
            $file->move(FCPATH . 'uploads/barang', $gambar);
            if ($barang['gambar'] !== 'default.svg' && is_file(FCPATH . 'uploads/barang/' . $barang['gambar'])) {
                unlink(FCPATH . 'uploads/barang/' . $barang['gambar']);
            }
        }

        $model->update($id, [
            'nama_brg'   => trim((string) $this->request->getPost('nama_brg')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'kategori'   => $this->request->getPost('kategori'),
            'harga'      => (int) $this->request->getPost('harga'),
            'stok'       => (int) $this->request->getPost('stok'),
            'gambar'     => $gambar,
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model  = new BarangModel();
        $barang = $model->find($id);
        if ($barang) {
            if ($barang['gambar'] !== 'default.svg' && is_file(FCPATH . 'uploads/barang/' . $barang['gambar'])) {
                unlink(FCPATH . 'uploads/barang/' . $barang['gambar']);
            }
            $model->delete($id);
        }
        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil dihapus.');
    }
}
