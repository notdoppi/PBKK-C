<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\UserModel;

class Overview extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $userModel    = new UserModel();

        $products   = $productModel->orderBy('created_at', 'DESC')->findAll();
        $totalValue = array_sum(array_column($products, 'price'));

        return view('admin/overview', [
            'title'         => 'Dashboard Overview — Tokobuah Admin',
            'totalProducts' => count($products),
            'totalUsers'    => $userModel->countAllResults(),
            'totalValue'    => $totalValue,
            'recentProducts'=> array_slice($products, 0, 5),
        ]);
    }
}
