<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\InvoiceModel;
use App\Models\PesananModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin — Toko Online CI4',
            'totalBarang'    => (new BarangModel())->countAllResults(),
            'totalInvoice'   => (new InvoiceModel())->countAllResults(),
            'totalRevenue'   => (new PesananModel())->getTotalRevenue(),
            'totalUsers'     => (new UserModel())->countAllResults(),
            'recentInvoices' => (new InvoiceModel())->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}
