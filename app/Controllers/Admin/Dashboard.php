<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $today = new \DateTimeImmutable('today');
        $startDate = $today->modify('-6 days')->format('Y-m-d');
        $dailySales = $db->table('orders')
            ->select('DATE(created_at) AS sale_date, SUM(total) AS revenue, COUNT(*) AS orders', false)
            ->where('created_at >=', $startDate . ' 00:00:00')
            ->where('status !=', 'cancelled')
            ->groupBy('sale_date')
            ->orderBy('sale_date', 'ASC')
            ->get()->getResultArray();
        $salesByDate = [];
        foreach ($dailySales as $sale) {
            $salesByDate[$sale['sale_date']] = $sale;
        }

        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $date = $today->modify('-' . $offset . ' days');
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->format('D, d M');
            $chartRevenue[] = (float) ($salesByDate[$key]['revenue'] ?? 0);
            $chartOrders[] = (int) ($salesByDate[$key]['orders'] ?? 0);
        }

        return view('admin/dashboard', [
            'productCount' => $db->table('products')->countAllResults(),
            'categoryCount' => $db->table('categories')->countAllResults(),
            'orderCount' => $db->table('orders')->countAllResults(),
            'customerCount' => $db->table('users')->where('role', 'customer')->countAllResults(),
            'revenueTotal' => (float) ($db->table('orders')
                ->selectSum('total', 'revenue')
                ->where('status !=', 'cancelled')
                ->get()->getRow()->revenue ?? 0),
            'monthOrderCount' => $db->table('orders')
                ->where('created_at >=', $today->modify('first day of this month')->format('Y-m-d') . ' 00:00:00')
                ->where('status !=', 'cancelled')
                ->countAllResults(),
            'salesChart' => [
                'labels' => $chartLabels,
                'revenue' => $chartRevenue,
                'orders' => $chartOrders,
            ],
            'topProducts' => $db->table('order_items oi')
                ->select('p.name, SUM(oi.quantity) AS units_sold, SUM(oi.quantity * oi.price) AS revenue', false)
                ->join('products p', 'p.id = oi.product_id')
                ->join('orders o', 'o.id = oi.order_id')
                ->where('o.status !=', 'cancelled')
                ->groupBy('p.id, p.name')
                ->orderBy('units_sold', 'DESC')
                ->limit(5)
                ->get()->getResultArray(),
            'recentOrders' => $db->table('orders o')
                ->select('o.*, u.name AS customer_name')
                ->join('users u', 'u.id = o.user_id')
                ->orderBy('o.id', 'DESC')
                ->limit(5)
                ->get()->getResultArray(),
        ]);
    }
}