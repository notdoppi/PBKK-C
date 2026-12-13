<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id_cart';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_user'];
    protected $useTimestamps    = true;

    public function getOrCreateForUser(int $userId): array
    {
        $cart = $this->where('id_user', $userId)->first();
        if ($cart) {
            return $cart;
        }

        $id = $this->insert(['id_user' => $userId], true);
        return $this->find($id);
    }
}
