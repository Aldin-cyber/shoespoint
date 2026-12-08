<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVariantPriceModel extends Model
{
    protected $table = 'product_variant_prices';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'size', 'color', 'price', 'created_at'];
}
