<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected ProductImageModel $imageModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->imageModel    = new ProductImageModel();
    }

    public function index()
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');
        $stockFilter = (string) ($this->request->getGet('stock_filter') ?? '');

        // Tugas 4: Statistik Dashboard Produk
        $db = \Config\Database::connect();
        $stats = [
            'total_products'   => $db->table('products')->countAllResults(),
            'total_categories' => $db->table('categories')->countAllResults(),
            'available'        => $db->table('products')->where('status', 'tersedia')->countAllResults(),
            'unavailable'      => $db->table('products')->where('status', 'tidak_tersedia')->countAllResults(),
            'low_stock'        => $db->table('products')->where('stock >', 0)->where('stock <=', 5)->countAllResults(),
            'out_of_stock'     => $db->table('products')->where('stock', 0)->countAllResults(),
        ];

        // Tugas 1 & 3: Pencarian, Filter Kategori, Filter Stok, dan Pagination
        $query = $this->productModel->withCategoryAndImage();

        if ($keyword !== '') {
            $query->groupStart()
                ->like('products.name', $keyword)
                ->orLike('products.description', $keyword)
                ->groupEnd();
        }

        if (! empty($categoryId) && ctype_digit((string) $categoryId)) {
            $query->where('products.id_category', (int) $categoryId);
        }

        if ($stockFilter === 'low') {
            $query->where('products.stock >', 0)->where('products.stock <=', 5);
        } elseif ($stockFilter === 'empty') {
            $query->where('products.stock', 0);
        } elseif ($stockFilter === 'inactive') {
            $query->where('products.status', 'tidak_tersedia');
        }

        $page     = max(1, (int) ($this->request->getGet('page') ?? 1));
        $products = $query->orderBy('products.id_product', 'DESC')->paginate(10, 'default', $page);

        return view('admin/products/index', [
            'title'       => 'Product Management - ShopEase',
            'products'    => $products,
            'pager'       => $this->productModel->pager,
            'categories'  => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'stats'       => $stats,
            'filters'     => [
                'q'            => $keyword,
                'category'     => $categoryId,
                'stock_filter' => $stockFilter,
            ],
        ]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'title'      => 'Tambah Produk - ShopEase',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'id_category' => [
                'rules'  => 'required|is_natural_no_zero|is_not_unique[categories.id_category]',
                'errors' => [
                    'required'           => 'Kategori wajib dipilih.',
                    'is_natural_no_zero' => 'Kategori tidak valid.',
                    'is_not_unique'      => 'Kategori yang dipilih tidak ditemukan.',
                ],
            ],
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required'   => 'Nama produk wajib diisi.',
                    'min_length' => 'Nama produk minimal 3 karakter.',
                ],
            ],
            'price' => [
                'rules'  => 'required|decimal|greater_than_equal_to[0]',
                'errors' => [
                    'required'              => 'Harga wajib diisi.',
                    'decimal'               => 'Harga harus berupa angka.',
                    'greater_than_equal_to' => 'Harga tidak boleh negatif.',
                ],
            ],
            'stock' => [
                'rules'  => 'required|is_natural',
                'errors' => [
                    'required'   => 'Stok wajib diisi.',
                    'is_natural' => 'Stok harus bilangan bulat tidak negatif.',
                ],
            ],
            'status' => [
                'rules'  => 'required|in_list[tersedia,tidak_tersedia]',
                'errors' => [
                    'in_list' => 'Status produk tidak valid.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Validasi gambar sebelum memulai transaksi
        $uploadError = $this->validateUploadedImages();
        if ($uploadError !== null) {
            return redirect()->back()->withInput()->with('error', $uploadError);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $name = trim((string) $this->request->getPost('name'));
            $slug = url_title($name, '-', true) . '-' . time();

            $productId = $this->productModel->insert([
                'id_category' => (int) $this->request->getPost('id_category'),
                'name'        => $name,
                'slug'        => $slug,
                'description' => trim((string) $this->request->getPost('description')) ?: null,
                'price'       => (float) $this->request->getPost('price'),
                'stock'       => (int) $this->request->getPost('stock'),
                'status'      => (string) $this->request->getPost('status'),
            ], true);

            $this->saveImages((int) $productId);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan produk.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan produk: ' . $e->getMessage());
        }

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/edit', [
            'title'      => 'Edit Produk - ShopEase',
            'product'    => $product,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'images'     => $this->imageModel
                ->where('id_product', $id)
                ->orderBy('is_primary', 'DESC')
                ->orderBy('id_image', 'ASC')
                ->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $rules = [
            'id_category' => 'required|is_natural_no_zero|is_not_unique[categories.id_category]',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|decimal|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[tersedia,tidak_tersedia]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $uploadError = $this->validateUploadedImages();
        if ($uploadError !== null) {
            return redirect()->back()->withInput()->with('error', $uploadError);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $name = trim((string) $this->request->getPost('name'));
            $this->productModel->update($id, [
                'id_category' => (int) $this->request->getPost('id_category'),
                'name'        => $name,
                'slug'        => url_title($name, '-', true) . '-' . $id,
                'description' => trim((string) $this->request->getPost('description')) ?: null,
                'price'       => (float) $this->request->getPost('price'),
                'stock'       => (int) $this->request->getPost('stock'),
                'status'      => (string) $this->request->getPost('status'),
            ]);

            $this->saveImages($id);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui produk.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateStock(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if (! $this->validate(['stock' => 'required|is_natural'])) {
            return redirect()->back()->with('error', 'Stok harus berupa bilangan bulat tidak negatif.');
        }

        $this->productModel->update($id, [
            'stock' => (int) $this->request->getPost('stock'),
        ]);

        return redirect()->back()->with('success', 'Stok produk "' . $product['name'] . '" berhasil diperbarui.');
    }

    public function setPrimaryImage(int $productId, int $imageId)
    {
        $image = $this->imageModel
            ->where('id_image', $imageId)
            ->where('id_product', $productId)
            ->first();

        if (! $image) {
            return redirect()->back()->with('error', 'Gambar tidak ditemukan.');
        }

        $this->imageModel->where('id_product', $productId)->set(['is_primary' => 0])->update();
        $this->imageModel->update($imageId, ['is_primary' => 1]);

        return redirect()->back()->with('success', 'Gambar utama produk berhasil diperbarui.');
    }

    public function deleteImage(int $productId, int $imageId)
    {
        $image = $this->imageModel
            ->where('id_image', $imageId)
            ->where('id_product', $productId)
            ->first();

        if (! $image) {
            return redirect()->back()->with('error', 'Gambar tidak ditemukan.');
        }

        $path = FCPATH . 'uploads/products/' . $image['image'];
        if (is_file($path)) {
            @unlink($path);
        }

        $wasPrimary = (int) $image['is_primary'] === 1;
        $this->imageModel->delete($imageId);

        // Jika gambar utama dihapus, tetapkan gambar tersisa pertama sebagai primary
        if ($wasPrimary) {
            $next = $this->imageModel->where('id_product', $productId)->orderBy('id_image', 'ASC')->first();
            if ($next) {
                $this->imageModel->update($next['id_image'], ['is_primary' => 1]);
            }
        }

        return redirect()->back()->with('success', 'Gambar produk berhasil dihapus.');
    }

    public function delete(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $images = $this->imageModel->where('id_product', $id)->findAll();
        foreach ($images as $image) {
            $path = FCPATH . 'uploads/products/' . $image['image'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $this->productModel->delete($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validateUploadedImages(): ?string
    {
        $files = $this->request->getFileMultiple('images');
        if (! $files) {
            $single = $this->request->getFile('image');
            $files  = $single ? [$single] : [];
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];
        $validCount   = 0;

        foreach ($files as $file) {
            if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (! $file->isValid()) {
                return 'File gambar gagal diunggah: ' . $file->getErrorString();
            }
            $validCount++;
            if ($validCount > 5) {
                return 'Maksimal 5 gambar dapat diunggah sekaligus.';
            }
            $ext = strtolower($file->getClientExtension());
            if (! in_array($file->getMimeType(), $allowedMimes, true) || ! in_array($ext, $allowedExts, true)) {
                return 'Format gambar tidak valid. Gunakan JPG, PNG, atau WEBP.';
            }
            if ($file->getSizeByUnit('mb') > 2) {
                return 'Ukuran setiap gambar maksimal 2 MB.';
            }
        }

        return null;
    }

    private function saveImages(int $productId): void
    {
        $files = $this->request->getFileMultiple('images');
        if (! $files) {
            $single = $this->request->getFile('image');
            $files  = $single ? [$single] : [];
        }

        if (empty($files)) {
            return;
        }

        $directory = FCPATH . 'uploads/products/';
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $hasPrimary = $this->imageModel
            ->where('id_product', $productId)
            ->where('is_primary', 1)
            ->countAllResults() > 0;

        foreach ($files as $file) {
            if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE || ! $file->isValid() || $file->hasMoved()) {
                continue;
            }

            $filename = $file->getRandomName();
            $file->move($directory, $filename);

            $isPrimary = $hasPrimary ? 0 : 1;
            $hasPrimary = true;

            $this->imageModel->insert([
                'id_product' => $productId,
                'image'      => $filename,
                'is_primary' => $isPrimary,
            ]);
        }
    }
}
