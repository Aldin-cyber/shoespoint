<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            }

            return redirect()->to('/customer/dashboard');
        }

        $products = (new ProductModel())
            ->where('status', 'active')
            ->where('stock >', 0)
            ->orderBy('id', 'DESC')
            ->findAll();

        $categoryNames = [];
        foreach ((new CategoryModel())->findAll() as $category) {
            $categoryNames[(int) $category['id']] = $category['name'];
        }

        $pricesByProduct = [];
        if ($products !== []) {
            $prices = db_connect()->table('product_variant_prices')
                ->whereIn('product_id', array_column($products, 'id'))
                ->get()->getResultArray();
            foreach ($prices as $variantPrice) {
                $pricesByProduct[(int) $variantPrice['product_id']][json_encode([
                    $variantPrice['size'] ?? '',
                    $variantPrice['color'] ?? '',
                ])] = (float) $variantPrice['price'];
            }
        }

        foreach ($products as &$product) {
            $sizeOptions = array_values(array_filter(
                array_map('trim', explode(',', (string) ($product['size'] ?? ''))),
                static fn ($value) => $value !== ''
            ));
            $colorOptions = array_values(array_filter(
                array_map('trim', explode(',', (string) ($product['color'] ?? ''))),
                static fn ($value) => $value !== ''
            ));
            $discount = (float) ($product['discount_percent'] ?? 0);
            $lowestSalePrice = null;
            $lowestRegularPrice = null;
            foreach ($sizeOptions ?: [null] as $size) {
                foreach ($colorOptions ?: [null] as $color) {
                    $key = json_encode([$size ?? '', $color ?? '']);
                    $regularPrice = $pricesByProduct[(int) $product['id']][$key] ?? (float) $product['price'];
                    $salePrice = round($regularPrice * (100 - $discount) / 100, 2);
                    if ($lowestSalePrice === null || $salePrice < $lowestSalePrice) {
                        $lowestSalePrice = $salePrice;
                        $lowestRegularPrice = $regularPrice;
                    }
                }
            }
            $product['starting_price'] = $lowestSalePrice ?? (float) $product['price'];
            $product['starting_regular_price'] = $lowestRegularPrice ?? (float) $product['price'];
            $product['category_name'] = $categoryNames[(int) $product['category_id']] ?? 'Lainnya';
        }
        unset($product);

        return view('home/index', [
            'products' => $products,
        ]);
    }
}
