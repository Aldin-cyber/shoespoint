<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        $db = db_connect();
        $cart = $db->table('carts')->where('user_id', $userId)->get()->getRowArray();
        $cartCount = 0;
        if ($cart) {
            $cartCount = (int) $db->table('cart_items')->selectSum('quantity')->where('cart_id', $cart['id'])->get()->getRow()->quantity;
        }

        $orders = (new \App\Models\OrderModel())
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(5);

        return view('customer/dashboard', [
            'cartCount' => $cartCount,
            'orders' => $orders,
        ]);
    }
}