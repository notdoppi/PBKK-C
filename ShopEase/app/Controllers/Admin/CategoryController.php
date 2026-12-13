<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $categories = $this->categoryModel
            ->select('categories.*, COUNT(products.id_product) AS product_count')
            ->join('products', 'products.id_category = categories.id_category', 'left')
            ->groupBy('categories.id_category')
            ->orderBy('categories.id_category', 'DESC')
            ->findAll();

        return view('admin/categories/index', [
            'title'      => 'Manajemen Kategori - ShopEase',
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        return view('admin/categories/create', [
            'title' => 'Tambah Kategori - ShopEase',
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $baseSlug = url_title($name, '-', true);
        $slug = $this->makeUniqueSlug($baseSlug);

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => $this->request->getPost('is_active') !== null ? (int) $this->request->getPost('is_active') : 1,
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', [
            'title'    => 'Edit Kategori - ShopEase',
            'category' => $category,
        ]);
    }

    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $baseSlug = url_title($name, '-', true);
        $slug = $this->makeUniqueSlug($baseSlug, $id);

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => $this->request->getPost('is_active') !== null ? (int) $this->request->getPost('is_active') : 1,
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $productModel = new ProductModel();
        $hasProducts  = $productModel->where('id_category', $id)->countAllResults();

        if ($hasProducts > 0) {
            return redirect()->back()
                ->with('error', 'Kategori masih memiliki produk (' . $hasProducts . ' produk) dan tidak dapat dihapus.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug ?: 'kategori';
        $counter = 1;
        while (true) {
            $builder = $this->categoryModel->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id_category !=', $ignoreId);
            }
            if (! $builder->first()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter++;
        }
    }
}
