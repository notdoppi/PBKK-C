**HANDS-ON LAB**

# **Product Management** **Aplikasi ShopEase menggunakan CodeIgniter 4**

Modul praktikum CRUD kategori, produk, dan pengelolaan gambar

# **A. Deskripsi Praktikum**

Mahasiswa mengembangkan modul Product Management pada aplikasi e-commerce ShopEase menggunakan CodeIgniter 4, PHP, MySQL, dan Bootstrap 5\. Modul digunakan Administrator dan Operator untuk mengelola kategori dan produk, mulai dari menambah, melihat, mengubah, menghapus, hingga mengunggah gambar produk. Pengembangan menggunakan arsitektur MVC.

# **B. Tujuan Pembelajaran**

* Membuat tabel kategori dan produk menggunakan MySQL.  
* Membuat relasi antar tabel menggunakan Foreign Key.  
* Mengimplementasikan CRUD (Create, Read, Update, Delete).  
* Membuat Model, Controller, Routes, dan View menggunakan CI4.  
* Mengimplementasikan upload gambar produk.  
* Menerapkan validasi data dan proteksi akses berdasarkan role.  
* Mengintegrasikan Product Management dengan database ShopEase.

# **C. Deskripsi Studi Kasus dan Fitur**

ShopEase membutuhkan modul pengelolaan katalog produk. Administrator dan Operator mengakses fitur sesuai hak akses yang diberikan.

| Modul | Fitur | Deskripsi |
| :---- | :---- | :---- |
| Kategori | Create / Read / Update / Delete | Tambah, lihat, ubah, dan hapus kategori. |
| Produk | Create / Read / Update / Delete | Kelola informasi produk. |
| Produk | Upload gambar | Unggah dan kelola gambar produk. |
| Produk | Search / Filter | Cari produk dan saring berdasarkan kategori. |
| Produk | Stock / Status | Atur jumlah stok dan ketersediaan. |

# **D. Arsitektur Aplikasi**

| Komponen | Tanggung Jawab |
| :---- | :---- |
| Administrator / Operator | Pengguna modul Product Management. |
| View – Bootstrap 5 | Menampilkan daftar produk, form tambah/edit, dan halaman kategori. |
| Routes.php | Memetakan URL dan HTTP request. |
| ProductController / CategoryController | Memproses validasi dan operasi CRUD. |
| ProductModel / CategoryModel / ProductImageModel | Mengakses data sesuai entitas. |
| MySQL db\_shopease | Menyimpan categories, products, dan product\_images. |
| AuthFilter | Memeriksa session dan role sebelum akses. |

# **E. Tahapan Implementasi**

| Tahap | Materi | Output |
| :---- | :---- | :---- |
| 1 | Database dan ERD | Tabel categories, products, product\_images |
| 2 | Model | CategoryModel, ProductModel, ProductImageModel |
| 3 | Controller | CategoryController, ProductController |
| 4 | Routing | Routes.php |
| 5 | View Kategori | CRUD kategori |
| 6 | View Produk | CRUD produk |
| 7 | Upload Gambar | Image management |
| 8 | Testing | Product Management berjalan |

# **F. Implementasi Database MySQL**

## **1\. Membuat database**

CREATE DATABASE IF NOT EXISTS db\_shopease;  
USE db\_shopease;

## **2\. Tabel categories**

CREATE TABLE categories (  
    id\_category INT AUTO\_INCREMENT PRIMARY KEY,  
    name VARCHAR(100) NOT NULL,  
    slug VARCHAR(120) NOT NULL UNIQUE,  
    description TEXT,  
    created\_at DATETIME NULL,  
    updated\_at DATETIME NULL  
);

## **3\. Tabel products**

CREATE TABLE products (  
    id\_product INT AUTO\_INCREMENT PRIMARY KEY,  
    id\_category INT NOT NULL,  
    name VARCHAR(150) NOT NULL,  
    slug VARCHAR(180) NOT NULL UNIQUE,  
    description TEXT,  
    price DECIMAL(12,2) NOT NULL DEFAULT 0,  
    stock INT NOT NULL DEFAULT 0,  
    status ENUM('tersedia','tidak\_tersedia')  
        NOT NULL DEFAULT 'tersedia',  
    created\_at DATETIME NULL,  
    updated\_at DATETIME NULL,  
    CONSTRAINT fk\_product\_category  
      FOREIGN KEY (id\_category)  
      REFERENCES categories(id\_category)  
      ON UPDATE CASCADE ON DELETE RESTRICT  
);

## **4\. Tabel product\_images**

CREATE TABLE product\_images (  
    id\_image INT AUTO\_INCREMENT PRIMARY KEY,  
    id\_product INT NOT NULL,  
    image VARCHAR(255) NOT NULL,  
    is\_primary TINYINT(1) DEFAULT 0,  
    created\_at DATETIME NULL,  
    CONSTRAINT fk\_image\_product  
      FOREIGN KEY (id\_product)  
      REFERENCES products(id\_product)  
      ON UPDATE CASCADE ON DELETE CASCADE  
);

## **5\. Relasi database**

| Relasi | Kardinalitas | Keterangan |
| :---- | :---- | :---- |
| categories → products | 1 : N | Satu kategori memiliki banyak produk. |
| products → product\_images | 1 : N | Satu produk memiliki banyak gambar. |

## **6\. Data awal**

INSERT INTO categories (name, slug, description)  
VALUES  
('Fashion', 'fashion', 'Produk fashion'),  
('Elektronik', 'elektronik', 'Produk elektronik'),  
('Olahraga', 'olahraga', 'Perlengkapan olahraga');  
   
INSERT INTO products  
(id\_category, name, slug, description, price, stock, status)  
VALUES  
(1, 'Sepatu Sneakers', 'sepatu-sneakers',  
 'Sepatu casual', 299000, 15, 'tersedia'),  
(2, 'Headphone Bluetooth', 'headphone-bluetooth',  
 'Headphone wireless', 350000, 10, 'tersedia');

# **G. Membuat Model**

## **1\. CategoryModel.php – app/Models/CategoryModel.php**

\<?php  
namespace App\\Models;  
use CodeIgniter\\Model;  
   
class CategoryModel extends Model  
{  
    protected \$table \= 'categories';  
    protected \$primaryKey \= 'id\_category';  
    protected \$returnType \= 'array';  
    protected \$allowedFields \= \['name', 'slug', 'description'\];  
    protected \$useTimestamps \= true;  
}

## **2\. ProductModel.php – app/Models/ProductModel.php**

\<?php  
namespace App\\Models;  
use CodeIgniter\\Model;  
   
class ProductModel extends Model  
{  
    protected \$table \= 'products';  
    protected \$primaryKey \= 'id\_product';  
    protected \$returnType \= 'array';  
    protected \$allowedFields \= \[  
        'id\_category', 'name', 'slug', 'description',  
        'price', 'stock', 'status'  
    \];  
    protected \$useTimestamps \= true;  
}

## **3\. ProductImageModel.php – app/Models/ProductImageModel.php**

\<?php  
namespace App\\Models;  
use CodeIgniter\\Model;  
   
class ProductImageModel extends Model  
{  
    protected \$table \= 'product\_images';  
    protected \$primaryKey \= 'id\_image';  
    protected \$returnType \= 'array';  
    protected \$allowedFields \= \['id\_product', 'image', 'is\_primary'\];  
}

# **H. Membuat Controller**

## **1\. ProductController.php – app/Controllers/Admin/ProductController.php**

\<?php  
namespace App\\Controllers\\Admin;  
   
use App\\Controllers\\BaseController;  
use App\\Models\\ProductModel;  
use App\\Models\\CategoryModel;  
use App\\Models\\ProductImageModel;  
   
class ProductController extends BaseController  
{  
    protected \$productModel;  
    protected \$categoryModel;  
    protected \$imageModel;  
   
    public function \_\_construct()  
    {  
        \$this-\>productModel \= new ProductModel();  
        \$this-\>categoryModel \= new CategoryModel();  
        \$this-\>imageModel \= new ProductImageModel();  
    }  
   
    public function index()  
    {  
        \$products \= \$this-\>productModel  
            \-\>select('products.\*, categories.name AS category\_name')  
            \-\>join('categories',  
                'categories.id\_category \= products.id\_category')  
            \-\>orderBy('products.id\_product', 'DESC')  
            \-\>findAll();  
   
        return view('admin/products/index', \[  
            'products' \=\> \$products  
        \]);  
    }  
   
    public function create()  
    {  
        return view('admin/products/create', \[  
            'categories' \=\> \$this-\>categoryModel-\>findAll()  
        \]);  
    }  
   
    public function store()  
    {  
        \$rules \= \[  
            'id\_category' \=\> 'required\|is\_natural\_no\_zero',  
            'name' \=\> 'required\|min\_length\[3\]\|max\_length\[150\]',  
            'price' \=\> 'required\|decimal',  
            'stock' \=\> 'required\|is\_natural'  
        \];  
   
        if (\!\$this-\>validate(\$rules)) {  
            return redirect()-\>back()-\>withInput()  
                \-\>with('errors', \$this-\>validator-\>getErrors());  
        }  
   
        \$name \= trim(\$this-\>request-\>getPost('name'));  
        \$id \= \$this-\>productModel-\>insert(\[  
            'id\_category' \=\> \$this-\>request-\>getPost('id\_category'),  
            'name' \=\> \$name,  
            'slug' \=\> url\_title(\$name, '-', true) . '-' . time(),  
            'description' \=\> \$this-\>request-\>getPost('description'),  
            'price' \=\> \$this-\>request-\>getPost('price'),  
            'stock' \=\> \$this-\>request-\>getPost('stock'),  
            'status' \=\> \$this-\>request-\>getPost('status')  
        \]);  
   
        \$this-\>saveImages(\$id);  
   
        return redirect()-\>to('/admin/products')  
            \-\>with('success', 'Produk berhasil ditambahkan.');  
    }  
   
    public function edit(\$id)  
    {  
        \$product \= \$this-\>productModel-\>find(\$id);  
        if (\!\$product) {  
            throw \\\\CodeIgniter\\\\Exceptions\\\\PageNotFoundException::forPageNotFound();  
        }  
   
        return view('admin/products/edit', \[  
            'product' \=\> \$product,  
            'categories' \=\> \$this-\>categoryModel-\>findAll(),  
            'images' \=\> \$this-\>imageModel  
                \-\>where('id\_product', \$id)-\>findAll()  
        \]);  
    }  
   
    public function update(\$id)  
    {  
        \$product \= \$this-\>productModel-\>find(\$id);  
        if (\!\$product) {  
            throw \\\\CodeIgniter\\\\Exceptions\\\\PageNotFoundException::forPageNotFound();  
        }  
   
        \$rules \= \[  
            'id\_category' \=\> 'required\|is\_natural\_no\_zero',  
            'name' \=\> 'required\|min\_length\[3\]\|max\_length\[150\]',  
            'price' \=\> 'required\|decimal',  
            'stock' \=\> 'required\|is\_natural'  
        \];  
   
        if (\!\$this-\>validate(\$rules)) {  
            return redirect()-\>back()-\>withInput()  
                \-\>with('errors', \$this-\>validator-\>getErrors());  
        }  
   
        \$name \= trim(\$this-\>request-\>getPost('name'));  
        \$this-\>productModel-\>update(\$id, \[  
            'id\_category' \=\> \$this-\>request-\>getPost('id\_category'),  
            'name' \=\> \$name,  
            'slug' \=\> url\_title(\$name, '-', true) . '-' . \$id,  
            'description' \=\> \$this-\>request-\>getPost('description'),  
            'price' \=\> \$this-\>request-\>getPost('price'),  
            'stock' \=\> \$this-\>request-\>getPost('stock'),  
            'status' \=\> \$this-\>request-\>getPost('status')  
        \]);  
   
        \$this-\>saveImages(\$id);  
   
        return redirect()-\>to('/admin/products')  
            \-\>with('success', 'Produk berhasil diperbarui.');  
    }  
   
    public function delete(\$id)  
    {  
        \$product \= \$this-\>productModel-\>find(\$id);  
        if (\!\$product) {  
            return redirect()-\>back()  
                \-\>with('error', 'Produk tidak ditemukan.');  
        }  
   
        \$images \= \$this-\>imageModel  
            \-\>where('id\_product', \$id)-\>findAll();  
   
        foreach (\$images as \$image) {  
            \$path \= FCPATH . 'uploads/products/' . \$image\['image'\];  
            if (is\_file(\$path)) unlink(\$path);  
        }  
   
        \$this-\>productModel-\>delete(\$id);  
   
        return redirect()-\>to('/admin/products')  
            \-\>with('success', 'Produk berhasil dihapus.');  
    }  
   
    private function saveImages(\$productId)  
    {  
        \$files \= \$this-\>request-\>getFileMultiple('images');  
        if (\!\$files) return;  
   
        \$directory \= FCPATH . 'uploads/products/';  
        if (\!is\_dir(\$directory)) mkdir(\$directory, 0755, true);  
   
        foreach (\$files as \$file) {  
            if (\!\$file-\>isValid() \|\| \$file-\>hasMoved()) continue;  
            if (\!in\_array(\$file-\>getMimeType(), \[  
                'image/jpeg', 'image/png', 'image/webp'  
            \])) continue;  
            if (\$file-\>getSizeByUnit('mb') \> 2\) continue;  
   
            \$filename \= \$file-\>getRandomName();  
            \$file-\>move(\$directory, \$filename);  
   
            \$this-\>imageModel-\>insert(\[  
                'id\_product' \=\> \$productId,  
                'image' \=\> \$filename,  
                'is\_primary' \=\> 0  
            \]);  
        }  
    }  
}

## **2\. CategoryController.php – app/Controllers/Admin/CategoryController.php**

\<?php  
namespace App\\Controllers\\Admin;  
   
use App\\Controllers\\BaseController;  
use App\\Models\\CategoryModel;  
use App\\Models\\ProductModel;  
   
class CategoryController extends BaseController  
{  
    protected \$categoryModel;  
   
    public function \_\_construct()  
    {  
        \$this-\>categoryModel \= new CategoryModel();  
    }  
   
    public function index()  
    {  
        return view('admin/categories/index', \[  
            'categories' \=\> \$this-\>categoryModel-\>findAll()  
        \]);  
    }  
   
    public function create()  
    {  
        return view('admin/categories/create');  
    }  
   
    public function store()  
    {  
        \$rules \= \['name' \=\> 'required\|min\_length\[3\]\|max\_length\[100\]'\];  
        if (\!\$this-\>validate(\$rules)) {  
            return redirect()-\>back()-\>withInput()  
                \-\>with('errors', \$this-\>validator-\>getErrors());  
        }  
   
        \$name \= trim(\$this-\>request-\>getPost('name'));  
        \$this-\>categoryModel-\>insert(\[  
            'name' \=\> \$name,  
            'slug' \=\> url\_title(\$name, '-', true) . '-' . time(),  
            'description' \=\> \$this-\>request-\>getPost('description')  
        \]);  
   
        return redirect()-\>to('/admin/categories')  
            \-\>with('success', 'Kategori berhasil ditambahkan.');  
    }  
   
    public function edit(\$id)  
    {  
        \$category \= \$this-\>categoryModel-\>find(\$id);  
        if (\!\$category) {  
            throw \\\\CodeIgniter\\\\Exceptions\\\\PageNotFoundException::forPageNotFound();  
        }  
        return view('admin/categories/edit', \['category' \=\> \$category\]);  
    }  
   
    public function update(\$id)  
    {  
        \$category \= \$this-\>categoryModel-\>find(\$id);  
        if (\!\$category) {  
            throw \\\\CodeIgniter\\\\Exceptions\\\\PageNotFoundException::forPageNotFound();  
        }  
   
        \$rules \= \['name' \=\> 'required\|min\_length\[3\]\|max\_length\[100\]'\];  
        if (\!\$this-\>validate(\$rules)) {  
            return redirect()-\>back()-\>withInput()  
                \-\>with('errors', \$this-\>validator-\>getErrors());  
        }  
   
        \$name \= trim(\$this-\>request-\>getPost('name'));  
        \$this-\>categoryModel-\>update(\$id, \[  
            'name' \=\> \$name,  
            'slug' \=\> url\_title(\$name, '-', true) . '-' . \$id,  
            'description' \=\> \$this-\>request-\>getPost('description')  
        \]);  
   
        return redirect()-\>to('/admin/categories')  
            \-\>with('success', 'Kategori berhasil diperbarui.');  
    }  
   
    public function delete(\$id)  
    {  
        \$productModel \= new ProductModel();  
        \$hasProducts \= \$productModel  
            \-\>where('id\_category', \$id)-\>countAllResults();  
   
        if (\$hasProducts \> 0\) {  
            return redirect()-\>back()  
                \-\>with('error', 'Kategori masih memiliki produk.');  
        }  
   
        \$this-\>categoryModel-\>delete(\$id);  
        return redirect()-\>to('/admin/categories')  
            \-\>with('success', 'Kategori berhasil dihapus.');  
    }  
}

# **I. Membuat Routes.php**

use App\\Controllers\\Admin\\ProductController;  
use App\\Controllers\\Admin\\CategoryController;  
   
\$routes-\>group('admin', \[  
    'filter' \=\> 'auth:admin,operator'  
\], static function (\$routes) {  
    \$routes-\>get('products', \[ProductController::class, 'index'\]);  
    \$routes-\>get('products/create', \[ProductController::class, 'create'\]);  
    \$routes-\>post('products/store', \[ProductController::class, 'store'\]);  
    \$routes-\>get('products/edit/(:num)', \[ProductController::class, 'edit'\]);  
    \$routes-\>post('products/update/(:num)', \[ProductController::class, 'update'\]);  
    \$routes-\>post('products/delete/(:num)', \[ProductController::class, 'delete'\]);  
   
    \$routes-\>get('categories', \[CategoryController::class, 'index'\]);  
    \$routes-\>get('categories/create', \[CategoryController::class, 'create'\]);  
    \$routes-\>post('categories/store', \[CategoryController::class, 'store'\]);  
    \$routes-\>get('categories/edit/(:num)', \[CategoryController::class, 'edit'\]);  
    \$routes-\>post('categories/update/(:num)', \[CategoryController::class, 'update'\]);  
    \$routes-\>post('categories/delete/(:num)', \[CategoryController::class, 'delete'\]);  
});  
Pastikan alias auth telah terdaftar pada app/Config/Filters.php dan AuthFilter mengizinkan role admin serta operator. Untuk kebutuhan produksi, pisahkan izin per aksi jika hak kedua role berbeda.

# **J. Membuat View Product Management**

## **1\. Daftar Produk – app/Views/admin/products/index.php**

\<\!DOCTYPE html\>  
\<html lang="id"\>  
\<head\>  
    \<meta charset="UTF-8"\>  
    \<meta name="viewport" content="width=device-width, initial-scale=1"\>  
    \<title\>Product Management \- ShopEase\</title\>  
    \<link href="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"  
          rel="stylesheet"\>  
\</head\>  
\<body class="bg-light"\>  
\<div class="container py-5"\>  
    \<div class="d-flex justify-content-between mb-4"\>  
        \<div\>  
            \<h3\>Product Management\</h3\>  
            \<p class="text-muted"\>Kelola katalog produk ShopEase\</p\>  
        \</div\>  
        \<a href="\<?= site\_url('admin/products/create') ?\>"  
           class="btn btn-primary"\>+ Tambah Produk\</a\>  
    \</div\>  
   
    \<?php if (session()-\>getFlashdata('success')): ?\>  
        \<div class="alert alert-success"\>  
            \<?= esc(session()-\>getFlashdata('success')) ?\>  
        \</div\>  
    \<?php endif; ?\>  
   
    \<?php if (session()-\>getFlashdata('error')): ?\>  
        \<div class="alert alert-danger"\>  
            \<?= esc(session()-\>getFlashdata('error')) ?\>  
        \</div\>  
    \<?php endif; ?\>  
   
    \<div class="card border-0 shadow-sm"\>  
        \<div class="card-body table-responsive"\>  
            \<table class="table table-hover align-middle"\>  
                \<thead class="table-light"\>  
                    \<tr\>  
                        \<th\>No.\</th\>\<th\>Nama Produk\</th\>\<th\>Kategori\</th\>  
                        \<th\>Harga\</th\>\<th\>Stok\</th\>\<th\>Status\</th\>\<th\>Aksi\</th\>  
                    \</tr\>  
                \</thead\>  
                \<tbody\>  
                \<?php foreach (\$products as \$i \=\> \$product): ?\>  
                    \<tr\>  
                        \<td\>\<?= \$i \+ 1 ?\>\</td\>  
                        \<td\>\<strong\>\<?= esc(\$product\['name'\]) ?\>\</strong\>\</td\>  
                        \<td\>\<?= esc(\$product\['category\_name'\]) ?\>\</td\>  
                        \<td\>Rp \<?= number\_format(\$product\['price'\], 0, ',', '.') ?\>\</td\>  
                        \<td\>\<?= esc(\$product\['stock'\]) ?\>\</td\>  
                        \<td\>  
                            \<?php if (\$product\['status'\] \=== 'tersedia'): ?\>  
                                \<span class="badge bg-success"\>Tersedia\</span\>  
                            \<?php else: ?\>  
                                \<span class="badge bg-secondary"\>Tidak Tersedia\</span\>  
                            \<?php endif; ?\>  
                        \</td\>  
                        \<td\>  
                            \<a href="\<?= site\_url('admin/products/edit/' . \$product\['id\_product'\]) ?\>"  
                               class="btn btn-warning btn-sm"\>Edit\</a\>  
                            \<form method="POST"  
                                  action="\<?= site\_url('admin/products/delete/' . \$product\['id\_product'\]) ?\>"  
                                  class="d-inline"  
                                  onsubmit="return confirm('Hapus produk ini?')"\>  
                                \<?= csrf\_field() ?\>  
                                \<button class="btn btn-danger btn-sm"\>Hapus\</button\>  
                            \</form\>  
                        \</td\>  
                    \</tr\>  
                \<?php endforeach; ?\>  
                \<?php if (empty(\$products)): ?\>  
                    \<tr\>\<td colspan="7" class="text-center"\>Belum ada data produk.\</td\>\</tr\>  
                \<?php endif; ?\>  
                \</tbody\>  
            \</table\>  
        \</div\>  
    \</div\>  
\</div\>  
\</body\>  
\</html\>

## **2\. Tambah Produk – app/Views/admin/products/create.php**

\<\!DOCTYPE html\>  
\<html lang="id"\>  
\<head\>  
    \<meta charset="UTF-8"\>  
    \<meta name="viewport" content="width=device-width, initial-scale=1"\>  
    \<title\>Tambah Produk \- ShopEase\</title\>  
    \<link href="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"  
          rel="stylesheet"\>  
\</head\>  
\<body class="bg-light"\>  
\<div class="container py-5"\>  
    \<div class="card border-0 shadow-sm"\>  
        \<div class="card-header bg-primary text-white p-3"\>  
            \<h4 class="mb-0"\>Tambah Produk\</h4\>  
        \</div\>  
        \<div class="card-body p-4"\>  
            \<?php if (session()-\>getFlashdata('errors')): ?\>  
                \<div class="alert alert-danger"\>  
                    \<ul class="mb-0"\>  
                    \<?php foreach (session()-\>getFlashdata('errors') as \$error): ?\>  
                        \<li\>\<?= esc(\$error) ?\>\</li\>  
                    \<?php endforeach; ?\>  
                    \</ul\>  
                \</div\>  
            \<?php endif; ?\>  
   
            \<form action="\<?= site\_url('admin/products/store') ?\>"  
                  method="POST" enctype="multipart/form-data"\>  
                \<?= csrf\_field() ?\>  
                \<div class="mb-3"\>  
                    \<label class="form-label"\>Nama Produk\</label\>  
                    \<input type="text" name="name" class="form-control"  
                           value="\<?= old('name') ?\>" required\>  
                \</div\>  
                \<div class="mb-3"\>  
                    \<label class="form-label"\>Kategori\</label\>  
                    \<select name="id\_category" class="form-select" required\>  
                        \<option value=""\>Pilih Kategori\</option\>  
                        \<?php foreach (\$categories as \$category): ?\>  
                            \<option value="\<?= \$category\['id\_category'\] ?\>"  
                                \<?= old('id\_category') \== \$category\['id\_category'\] ? 'selected' : '' ?\>\>  
                                \<?= esc(\$category\['name'\]) ?\>  
                            \</option\>  
                        \<?php endforeach; ?\>  
                    \</select\>  
                \</div\>  
                \<div class="mb-3"\>  
                    \<label class="form-label"\>Deskripsi\</label\>  
                    \<textarea name="description" class="form-control"  
                              rows="4"\>\<?= old('description') ?\>\</textarea\>  
                \</div\>  
                \<div class="row"\>  
                    \<div class="col-md-6 mb-3"\>  
                        \<label class="form-label"\>Harga\</label\>  
                        \<input type="number" name="price" class="form-control"  
                               min="0" step="0.01" value="\<?= old('price') ?\>" required\>  
                    \</div\>  
                    \<div class="col-md-6 mb-3"\>  
                        \<label class="form-label"\>Stok\</label\>  
                        \<input type="number" name="stock" class="form-control"  
                               min="0" value="\<?= old('stock', 0\) ?\>" required\>  
                    \</div\>  
                \</div\>  
                \<div class="mb-3"\>  
                    \<label class="form-label"\>Status Produk\</label\>  
                    \<select name="status" class="form-select"\>  
                        \<option value="tersedia"\>Tersedia\</option\>  
                        \<option value="tidak\_tersedia"\>Tidak Tersedia\</option\>  
                    \</select\>  
                \</div\>  
                \<div class="mb-4"\>  
                    \<label class="form-label"\>Gambar Produk\</label\>  
                    \<input type="file" name="images\[\]" class="form-control"  
                           accept="image/jpeg,image/png,image/webp" multiple\>  
                    \<small class="text-muted"\>Format JPG, PNG, WEBP. Maksimal 2 MB per gambar.\</small\>  
                \</div\>  
                \<button type="submit" class="btn btn-primary"\>Simpan Produk\</button\>  
                \<a href="\<?= site\_url('admin/products') ?\>" class="btn btn-secondary"\>Kembali\</a\>  
            \</form\>  
        \</div\>  
    \</div\>  
\</div\>  
\</body\>  
\</html\>

## **3\. Edit Produk – app/Views/admin/products/edit.php**

Buat halaman edit dengan form yang sama seperti halaman tambah produk, lalu sesuaikan:

* Isi setiap input menggunakan data \$product.  
* Gunakan action admin/products/update/{id\_product}.  
* Gunakan method POST dan enctype multipart/form-data.  
* Pilih kategori sesuai id\_category produk.  
* Tampilkan gambar tersimpan melalui data \$images.  
* Sediakan input images\[\] untuk menambahkan gambar baru.

\<form method="POST" enctype="multipart/form-data"  
      action="\<?= site\_url('admin/products/update/' . \$product\['id\_product'\]) ?\>"\>  
    \<?= csrf\_field() ?\>  
    \<input type="text" name="name"  
           value="\<?= old('name', \$product\['name'\]) ?\>" class="form-control"\>  
    \<input type="number" name="price"  
           value="\<?= old('price', \$product\['price'\]) ?\>" class="form-control"\>  
    \<input type="number" name="stock"  
           value="\<?= old('stock', \$product\['stock'\]) ?\>" class="form-control"\>  
    \<input type="file" name="images\[\]" class="form-control" multiple\>  
    \<button type="submit" class="btn btn-primary"\>Update Produk\</button\>  
\</form\>

# **K. Membuat Halaman Kategori**

Buat tiga halaman pada app/Views/admin/categories/.

| File | Fungsi |
| :---- | :---- |
| index.php | Menampilkan daftar kategori. |
| create.php | Form tambah kategori. |
| edit.php | Form edit kategori. |

Contoh form tambah kategori:

\<form method="POST" action="\<?= site\_url('admin/categories/store') ?\>"\>  
    \<?= csrf\_field() ?\>  
    \<div class="mb-3"\>  
        \<label\>Nama Kategori\</label\>  
        \<input type="text" name="name" class="form-control" required\>  
    \</div\>  
    \<div class="mb-3"\>  
        \<label\>Deskripsi\</label\>  
        \<textarea name="description" class="form-control"\>\</textarea\>  
    \</div\>  
    \<button type="submit" class="btn btn-primary"\>Simpan Kategori\</button\>  
\</form\>

# **L. Pengujian Aplikasi**

## **1\. Menjalankan aplikasi**

php spark serve

## **2\. URL pengujian**

| Halaman | URL |
| :---- | :---- |
| Daftar Produk | /admin/products |
| Tambah Produk | /admin/products/create |
| Edit Produk | /admin/products/edit/1 |
| Daftar Kategori | /admin/categories |
| Tambah Kategori | /admin/categories/create |
| Edit Kategori | /admin/categories/edit/1 |

Akses halaman setelah login sebagai Admin atau Operator.

## **3\. Skenario pengujian**

| No. | Skenario | Hasil yang Diharapkan |
| :---- | :---- | :---- |
| 1 | Tambah kategori | Data tersimpan. |
| 2 | Tambah produk | Data tersimpan. |
| 3 | Produk tanpa kategori | Ditolak. |
| 4 | Edit produk | Data berubah. |
| 5 | Hapus produk | Data terhapus. |
| 6 | Upload gambar | File tersimpan. |
| 7 | Tambah produk dengan stok 0 | Data tersimpan. |
| 8 | Hapus kategori yang masih digunakan | Ditolak. |
| 9 | Customer membuka halaman Admin | Akses ditolak. |
| 10 | Operator membuka halaman produk | Akses diizinkan. |

# **M. Struktur Folder Hasil Implementasi**

app/  
├── Controllers/  
│   └── Admin/  
│       ├── ProductController.php  
│       └── CategoryController.php  
├── Models/  
│   ├── ProductModel.php  
│   ├── CategoryModel.php  
│   └── ProductImageModel.php  
├── Views/  
│   └── admin/  
│       ├── products/  
│       │   ├── index.php  
│       │   ├── create.php  
│       │   └── edit.php  
│       └── categories/  
│           ├── index.php  
│           ├── create.php  
│           └── edit.php  
├── Config/  
│   └── Routes.php  
└── Filters/  
    └── AuthFilter.php  
   
public/  
└── uploads/  
    └── products/

# **N. Checklist Keberhasilan Praktikum**

☐  Database categories berhasil dibuat.

☐  Database products berhasil dibuat.

☐  Database product\_images berhasil dibuat.

☐  Relasi Foreign Key berhasil diterapkan.

☐  CategoryModel berhasil dibuat.

☐  ProductModel berhasil dibuat.

☐  ProductImageModel berhasil dibuat.

☐  ProductController berhasil dibuat.

☐  CategoryController berhasil dibuat.

☐  Routes.php berhasil dikonfigurasi.

☐  Halaman daftar produk berhasil ditampilkan.

☐  Tambah dan edit produk berhasil.

☐  Hapus produk berhasil.

☐  Upload gambar produk berhasil.

☐  CRUD kategori berhasil.

☐  AuthFilter berhasil membatasi akses.

# **O. Tugas Pengembangan Mahasiswa**

## **Tugas 1 – Product Search**

* Pencarian berdasarkan nama produk.  
* Filter berdasarkan kategori.  
* Pagination.

## **Tugas 2 – Product Image Gallery**

* Menampilkan beberapa gambar produk.  
* Menentukan gambar utama.  
* Menghapus gambar tertentu.  
* Preview sebelum upload.

## **Tugas 3 – Inventory Management**

* Update stok.  
* Menampilkan produk dengan stok rendah.  
* Menampilkan produk yang stoknya habis.

## **Tugas 4 – Dashboard Product**

* Menghitung jumlah seluruh produk.  
* Menghitung jumlah kategori.  
* Menghitung produk tersedia dan tidak tersedia.

# **P. Output Akhir Praktikum**

* CRUD kategori dan produk.  
* Upload dan pengelolaan gambar.  
* Pengaturan harga, stok, dan status produk.  
* Pencarian dan filter produk.  
* Proteksi akses Admin dan Operator.  
* Integrasi database MySQL.

# **Q. Rubrik Penilaian Praktikum**

| Komponen Penilaian | Bobot |
| :---- | :---- |
| Database dan ERD | 15% |
| Model dan Controller | 20% |
| Implementasi CRUD | 25% |
| Desain UI/UX | 15% |
| Upload gambar | 10% |
| Validasi dan keamanan | 10% |
| Pengujian aplikasi | 5% |
| TOTAL | 100% |

# **R. Tahapan Pengembangan ShopEase Berikutnya**

| Tahap | Modul | Cakupan |
| :---- | :---- | :---- |
| 1 | Authentication | Registrasi, Login, Logout, Session, dan Role. |
| 2 | Dashboard Customer | Profil dan ringkasan aktivitas. |
| 3 | Product Management | CRUD kategori, produk, dan gambar. |
| 4 | Shopping Cart | Keranjang belanja dan pengelolaan item. |
| 5 | Checkout & Payment | Pembuatan pesanan dan pembayaran. |
| 6 | Order Management | Pengelolaan pesanan Admin dan Operator. |

# **Catatan Teknis dan Keamanan**

* Validasi bahwa id\_category benar-benar ada sebelum menyimpan produk.  
* Kelola gambar utama dan penghapusan file fisik ketika gambar dihapus individual.  
* Gunakan transaksi database saat menyimpan produk dan gambar agar data tetap konsisten.  
* Periksa MIME type, ekstensi, ukuran, dan jumlah file upload; jangan hanya mengandalkan atribut accept pada HTML.  
* Gunakan nama file acak dan direktori upload yang tidak mengizinkan eksekusi script.  
* Gunakan proteksi CSRF dan validasi server-side.  
* Pisahkan otorisasi per aksi jika hak Admin dan Operator berbeda.  
* Gunakan HTTPS dan konfigurasi deployment yang aman.

Catatan: kode pada modul ini merupakan fondasi praktikum. Sebelum digunakan pada produksi, lengkapi penanganan kegagalan upload, transaksi database, otorisasi per aksi, pagination, dan pengelolaan gambar utama.

# **Penutup**

Setelah menyelesaikan praktikum ini, mahasiswa diharapkan mampu membangun Product Management dengan CodeIgniter 4, memahami relasi database, menerapkan CRUD, mengelola gambar produk, serta menerapkan validasi dan proteksi akses. Modul ini menjadi dasar untuk pengembangan Shopping Cart, Checkout & Payment, dan Order Management pada aplikasi ShopEase.