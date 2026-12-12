<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InvoiceModel;
use App\Models\PesananModel;

class Invoice extends BaseController
{
    public function index(): string
    {
        return view('admin/invoice/index', [
            'title'    => 'Daftar Invoice — Admin Toko Online',
            'invoices' => (new InvoiceModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function detail(int $id)
    {
        $invoice = (new InvoiceModel())->find($id);
        if (! $invoice) {
            return redirect()->to('/admin/invoice')->with('error', 'Invoice tidak ditemukan.');
        }

        return view('admin/invoice/detail', [
            'title'   => 'Detail Invoice #' . $id,
            'invoice' => $invoice,
            'items'   => (new PesananModel())->getByInvoice($id),
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        (new InvoiceModel())->update($id, ['status' => $status]);
        return redirect()->to('/admin/invoice/detail/' . $id)->with('success', 'Status invoice diperbarui menjadi ' . $status);
    }
}
