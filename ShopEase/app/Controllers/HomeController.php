<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $categories = $categoryModel
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();

        $featuredProducts = $productModel
            ->withCategoryAndImage()
            ->where('products.status', 'tersedia')
            ->orderBy('products.id_product', 'DESC')
            ->findAll(8);

        return view('frontend/home', [
            'title'            => 'ShopEase - Toko Online Modern & Terpercaya',
            'categories'       => $categories,
            'featuredProducts' => $featuredProducts,
        ]);
    }

    public function about()
    {
        return view('frontend/about', [
            'title' => 'Tentang Kami - ShopEase',
        ]);
    }

    public function contact()
    {
        return view('frontend/contact', [
            'title' => 'Hubungi Kami - ShopEase',
        ]);
    }

    public function sendContact()
    {
        $rules = [
            'name'    => 'required|min_length[3]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to('/contact')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti.');
    }
}
