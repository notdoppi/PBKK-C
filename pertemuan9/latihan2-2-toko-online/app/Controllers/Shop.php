<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Shop extends BaseController
{
    public function index(): string
    {
        $model = new BarangModel();
        $q     = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $model->groupStart()
                ->like('nama_brg', $q)
                ->orLike('keterangan', $q)
                ->orLike('kategori', $q)
                ->groupEnd();
        }

        return view('shop/index', [
            'title'          => 'Toko Online CI4 — Belanja Mudah & Cepat',
            'barang'         => $model->orderBy('id_brg', 'DESC')->findAll(),
            'kategoriList'   => BarangModel::KATEGORI_LIST,
            'activeKategori' => '',
            'q'              => $q,
        ]);
    }

    public function kategori(string $slug): string
    {
        $kategoriName = urldecode($slug);
        $model        = new BarangModel();

        return view('shop/index', [
            'title'          => 'Kategori ' . $kategoriName . ' — Toko Online CI4',
            'barang'         => $model->where('kategori', $kategoriName)->orderBy('id_brg', 'DESC')->findAll(),
            'kategoriList'   => BarangModel::KATEGORI_LIST,
            'activeKategori' => $kategoriName,
            'q'              => '',
        ]);
    }

    public function detail(int $id)
    {
        $barang = (new BarangModel())->find($id);
        if (! $barang) {
            return redirect()->to('/')->with('error', 'Barang tidak ditemukan.');
        }

        return view('shop/detail', [
            'title'  => $barang['nama_brg'] . ' — Toko Online CI4',
            'barang' => $barang,
        ]);
    }
}
