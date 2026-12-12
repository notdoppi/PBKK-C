<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index(): string
    {
        return view('admin/product/list', [
            'title'    => 'Daftar Produk — Tokobuah Admin',
            'products' => $this->productModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function add(): string
    {
        return view('admin/product/new_form', [
            'title' => 'Tambah Produk — Tokobuah Admin',
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[255]',
            'price'       => 'required|numeric|greater_than[0]',
            'description' => 'required|min_length[5]',
            'image'       => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = 'default.svg';
        $file      = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'upload/product', $imageName);
        }

        $productId = 'PRD-' . strtoupper(substr(uniqid(), -6));

        $this->productModel->insert([
            'product_id'  => $productId,
            'name'        => $this->request->getPost('name'),
            'price'       => (int) $this->request->getPost('price'),
            'image'       => $imageName,
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/product/edit_form', [
            'title'   => 'Edit Produk — Tokobuah Admin',
            'product' => $product,
        ]);
    }

    public function update(string $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[255]',
            'price'       => 'required|numeric|greater_than[0]',
            'description' => 'required|min_length[5]',
            'image'       => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $product['image'];
        $file      = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newImageName = $file->getRandomName();
            $file->move(FCPATH . 'upload/product', $newImageName);

            // Hapus file lama jika bukan default.svg
            $this->deleteImageFile($product['image']);
            $imageName = $newImageName;
        }

        $this->productModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'price'       => (int) $this->request->getPost('price'),
            'image'       => $imageName,
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete(string $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $this->deleteImageFile($product['image']);
        $this->productModel->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }

    private function deleteImageFile(?string $filename): void
    {
        if ($filename && $filename !== 'default.svg' && $filename !== 'default.jpg') {
            $path = FCPATH . 'upload/product/' . $filename;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
