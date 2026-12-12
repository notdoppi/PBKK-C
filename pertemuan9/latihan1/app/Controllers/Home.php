<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        return view('public/home', [
            'title'    => 'Tokobuah — Beranda',
            'products' => $productModel->orderBy('created_at', 'DESC')->findAll(6),
        ]);
    }

    public function about(): string
    {
        return view('public/about', [
            'title' => 'Tentang Kami — Tokobuah',
        ]);
    }

    public function contact(): string
    {
        return view('public/contact', [
            'title' => 'Kontak — Tokobuah',
        ]);
    }

    public function sendContact()
    {
        $rules = [
            'name'    => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to('/contact')->with('success', 'Terima kasih, pesan Anda telah kami terima!');
    }
}
