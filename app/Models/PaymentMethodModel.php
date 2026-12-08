<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentMethodModel extends Model
{
    protected $table = 'payment_methods';
    protected $primaryKey = 'code';
    protected $allowedFields = [
        'code',
        'label',
        'type',
        'account_number',
        'account_name',
        'enabled',
        'sort_order',
    ];
    protected $useTimestamps = false;

    public function getMethods(): array
    {
        $methods = [];
        foreach ($this->orderBy('sort_order', 'ASC')->orderBy('label', 'ASC')->findAll() as $method) {
            $method['enabled'] = (bool) $method['enabled'];
            $methods[$method['code']] = $method;
        }

        return $methods;
    }
}
