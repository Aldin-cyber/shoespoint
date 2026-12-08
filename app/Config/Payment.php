<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Payment extends BaseConfig
{
    private const EWALLET_NUMBER = '087735351661';
    private const ACCOUNT_NAME = 'Aldin Adha Pratama';

    public array $methods = [
        'bank_bca' => [
            'label' => 'Transfer Bank - BCA',
            'type' => 'bank',
            'account_number' => '',
            'account_name' => '',
        ],
        'bank_bni' => [
            'label' => 'Transfer Bank - BNI',
            'type' => 'bank',
            'account_number' => '',
            'account_name' => '',
        ],
        'bank_bri' => [
            'label' => 'Transfer Bank - BRI',
            'type' => 'bank',
            'account_number' => '',
            'account_name' => '',
        ],
        'bank_btn' => [
            'label' => 'Transfer Bank - BTN',
            'type' => 'bank',
            'account_number' => '',
            'account_name' => '',
        ],
        'ewallet_dana' => [
            'label' => 'E-Wallet - DANA',
            'type' => 'ewallet',
            'account_number' => self::EWALLET_NUMBER,
            'account_name' => self::ACCOUNT_NAME,
        ],
        'ewallet_gopay' => [
            'label' => 'E-Wallet - GoPay',
            'type' => 'ewallet',
            'account_number' => self::EWALLET_NUMBER,
            'account_name' => self::ACCOUNT_NAME,
        ],
        'ewallet_shopeepay' => [
            'label' => 'E-Wallet - ShopeePay',
            'type' => 'ewallet',
            'account_number' => self::EWALLET_NUMBER,
            'account_name' => self::ACCOUNT_NAME,
        ],
        'cod' => [
            'label' => 'COD (Bayar di tempat)',
            'type' => 'cod',
            'account_number' => '',
            'account_name' => '',
        ],
    ];
}
