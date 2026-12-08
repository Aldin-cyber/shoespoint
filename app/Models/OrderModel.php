<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'invoice',
        'total',
        'address',
        'province',
        'city',
        'district',
        'village',
        'address_description',
        'whatsapp',
        'map_url',
        'payment_method',
        'payment_status',
        'payment_proof',
        'status'
    ];
    protected $useTimestamps = true;
}