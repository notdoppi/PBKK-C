<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id_product';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_category',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Query builder helper that joins category name and primary image filename.
     */
    public function withCategoryAndImage(): self
    {
        return $this->select(
            'products.*, categories.name AS category_name, categories.slug AS category_slug, '
            . '(SELECT pi.image FROM product_images pi WHERE pi.id_product = products.id_product ORDER BY pi.is_primary DESC, pi.id_image ASC LIMIT 1) AS primary_image'
        )
            ->join('categories', 'categories.id_category = products.id_category');
    }
}
