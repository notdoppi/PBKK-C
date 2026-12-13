<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function catalog()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $keyword  = trim((string) $this->request->getGet('q'));
        $catParam = trim((string) $this->request->getGet('category'));
        $sort     = (string) ($this->request->getGet('sort') ?? 'latest');

        // BR-002: hanya produk aktif ('tersedia') yang tampil pada katalog customer
        $query = $productModel
            ->withCategoryAndImage()
            ->where('products.status', 'tersedia')
            ->where('categories.is_active', 1);

        if ($keyword !== '') {
            $query->groupStart()
                ->like('products.name', $keyword)
                ->orLike('products.description', $keyword)
                ->groupEnd();
        }

        if ($catParam !== '') {
            if (ctype_digit($catParam)) {
                $query->where('products.id_category', (int) $catParam);
            } else {
                $query->where('categories.slug', $catParam);
            }
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('products.price', 'ASC');
                break;
            case 'price_desc':
                $query->orderBy('products.price', 'DESC');
                break;
            case 'name_asc':
                $query->orderBy('products.name', 'ASC');
                break;
            default:
                $query->orderBy('products.id_product', 'DESC');
                break;
        }

        $page       = max(1, (int) ($this->request->getGet('page') ?? 1));
        $products   = $query->paginate(8, 'default', $page);
        $categories = $categoryModel->where('is_active', 1)->orderBy('name', 'ASC')->findAll();

        return view('frontend/catalog', [
            'title'      => 'Katalog Produk - ShopEase',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => $categories,
            'filters'    => [
                'q'        => $keyword,
                'category' => $catParam,
                'sort'     => $sort,
            ],
        ]);
    }

    public function detail(int $id)
    {
        $productModel = new ProductModel();
        $imageModel   = new ProductImageModel();

        $product = $productModel
            ->withCategoryAndImage()
            ->where('products.status', 'tersedia')
            ->where('products.id_product', $id)
            ->first();

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sedang tidak tersedia.');
        }

        $images = $imageModel
            ->where('id_product', $id)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('id_image', 'ASC')
            ->findAll();

        $related = $productModel
            ->withCategoryAndImage()
            ->where('products.status', 'tersedia')
            ->where('products.id_category', $product['id_category'])
            ->where('products.id_product !=', $id)
            ->findAll(4);

        return view('frontend/product_detail', [
            'title'   => $product['name'] . ' - ShopEase',
            'product' => $product,
            'images'  => $images,
            'related' => $related,
        ]);
    }
}
