<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'product_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['product_id', 'name', 'price', 'image', 'description'];

    protected $validationRules = [
        'name'        => 'required|min_length[2]|max_length[255]',
        'price'       => 'required|numeric|greater_than[0]',
        'description' => 'required|min_length[5]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama produk wajib diisi.',
            'min_length' => 'Nama produk minimal 2 karakter.',
        ],
        'price' => [
            'required'     => 'Harga produk wajib diisi.',
            'numeric'      => 'Harga harus berupa angka.',
            'greater_than' => 'Harga harus lebih dari 0.',
        ],
        'description' => [
            'required'   => 'Deskripsi produk wajib diisi.',
            'min_length' => 'Deskripsi minimal 5 karakter.',
        ],
    ];
}
