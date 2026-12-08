<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Models\UserModel;

class Cart extends BaseController
{
    private function cartId(): int
    {
        $model = new CartModel();
        $cart = $model->where('user_id', session()->get('user_id'))->first();

        if ($cart) {
            return (int) $cart['id'];
        }

        return (int) $model->insert([
            'user_id' => session()->get('user_id'),
            'created_at' => date('Y-m-d H:i:s'),
        ], true);
    }

    private function cartItems(int $cartId): array
    {
        $items = db_connect()->table('cart_items ci')
            ->select('ci.id, ci.quantity, ci.color AS selected_color, ci.size AS selected_size, p.id AS product_id, p.name, COALESCE(pvp.price, p.price) AS regular_price, p.discount_percent, p.image, p.color, p.size, pv.id AS variant_id, CASE WHEN EXISTS (SELECT 1 FROM product_variants pve WHERE pve.product_id = p.id) THEN 1 ELSE 0 END AS has_variant_stock, CASE WHEN EXISTS (SELECT 1 FROM product_variants pve WHERE pve.product_id = p.id) THEN COALESCE(pv.stock, 0) ELSE p.stock END AS stock', false)
            ->join('products p', 'p.id = ci.product_id')
            ->join('product_variants pv', 'pv.product_id = p.id AND (CAST(pv.size AS BINARY) = CAST(ci.size AS BINARY) OR (pv.size IS NULL AND ci.size IS NULL)) AND (CAST(pv.color AS BINARY) = CAST(ci.color AS BINARY) OR (pv.color IS NULL AND ci.color IS NULL))', 'left', false)
            ->join('product_variant_prices pvp', 'pvp.product_id = p.id AND (CAST(pvp.size AS BINARY) = CAST(ci.size AS BINARY) OR (pvp.size IS NULL AND ci.size IS NULL)) AND (CAST(pvp.color AS BINARY) = CAST(ci.color AS BINARY) OR (pvp.color IS NULL AND ci.color IS NULL))', 'left', false)
            ->where('ci.cart_id', $cartId)
            ->get()->getResultArray();

        foreach ($items as &$item) {
            $item['price'] = $this->discountedPrice((float) $item['regular_price'], (float) $item['discount_percent']);
        }
        unset($item);
        return $items;
    }

    private function discountedPrice(float $price, float $discountPercent): float
    {
        return round($price * (100 - $discountPercent) / 100, 2);
    }

    private function selectedProduct(int $productId, int $quantity, ?string $color, ?string $size): ?array
    {
        $product = (new ProductModel())->find($productId);
        if (!$product || $product['status'] !== 'active' || $quantity < 1) {
            return null;
        }

        $colorOptions = array_values(array_filter(
            array_map('trim', explode(',', (string) ($product['color'] ?? ''))),
            static fn ($option) => $option !== ''
        ));
        $sizeOptions = array_values(array_filter(
            array_map('trim', explode(',', (string) ($product['size'] ?? ''))),
            static fn ($option) => $option !== ''
        ));

        $selectedColor = $color === null ? '' : trim($color);
        $selectedSize = $size === null ? '' : trim($size);
        if (($colorOptions !== [] && !in_array($selectedColor, $colorOptions, true))
            || ($sizeOptions !== [] && !in_array($selectedSize, $sizeOptions, true))) {
            return null;
        }

        $selectedColor = $colorOptions === [] ? null : $selectedColor;
        $selectedSize = $sizeOptions === [] ? null : $selectedSize;
        $hasVariantStock = (new ProductVariantModel())->where('product_id', $productId)->countAllResults() > 0;
        $variant = null;
        $availableStock = (int) $product['stock'];
        if ($hasVariantStock) {
            $variantQuery = (new ProductVariantModel())->where('product_id', $productId);
            $variantQuery->where('size', $selectedSize);
            $variantQuery->where('color', $selectedColor);
            $variant = $variantQuery->first();
            if (!$variant) {
                return null;
            }
            $availableStock = (int) $variant['stock'];
        }
        if ($quantity > $availableStock) {
            return null;
        }

        $variantPrice = db_connect()->table('product_variant_prices')
            ->where('product_id', $productId)
            ->where('size', $selectedSize)
            ->where('color', $selectedColor)
            ->get()->getRowArray();
        $regularPrice = (float) ($variantPrice['price'] ?? $product['price']);
        $discountPercent = (float) ($product['discount_percent'] ?? 0);

        return [
            'product_id' => (int) $product['id'],
            'name' => $product['name'],
            'regular_price' => $regularPrice,
            'discount_percent' => $discountPercent,
            'price' => $this->discountedPrice($regularPrice, $discountPercent),
            'image' => $product['image'],
            'stock' => $availableStock,
            'variant_id' => $variant ? (int) $variant['id'] : null,
            'has_variant_stock' => $hasVariantStock ? 1 : 0,
            'color' => $product['color'],
            'size' => $product['size'],
            'quantity' => $quantity,
            'selected_color' => $selectedColor,
            'selected_size' => $selectedSize,
        ];
    }

    public function index()
    {
        $items = $this->cartItems($this->cartId());
        $total = array_reduce($items, static fn ($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $itemCount = array_sum(array_column($items, 'quantity'));
        $hasUnavailableItems = false;
        foreach ($items as $item) {
            if ((int) $item['quantity'] > (int) $item['stock']) {
                $hasUnavailableItems = true;
                break;
            }
        }

        return view('customer/cart', [
            'items' => $items,
            'total' => $total,
            'itemCount' => $itemCount,
            'hasUnavailableItems' => $hasUnavailableItems,
        ]);
    }

    public function shop()
    {
        $products = (new ProductModel())
            ->where('status', 'active')
            ->where('stock >', 0)
            ->orderBy('id', 'DESC')
            ->findAll();

        $galleryByProduct = [];
        $variantsByProduct = [];
        $pricesByProduct = [];
        $categoryNames = [];
        $shopCategories = [];
        if ($products !== []) {
            $db = db_connect();
            foreach ((new CategoryModel())->findAll() as $category) {
                $categoryNames[(int) $category['id']] = $category['name'];
            }
            $galleryImages = $db->table('product_images')
                ->whereIn('product_id', array_column($products, 'id'))
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();
            foreach ($galleryImages as $galleryImage) {
                $galleryByProduct[(int) $galleryImage['product_id']][] = $galleryImage['image_name'];
            }
            $variants = $db->table('product_variants')
                ->whereIn('product_id', array_column($products, 'id'))
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();
            foreach ($variants as $variant) {
                $variantsByProduct[(int) $variant['product_id']][] = [
                    'size' => $variant['size'],
                    'color' => $variant['color'],
                    'stock' => (int) $variant['stock'],
                ];
            }
            $variantPrices = $db->table('product_variant_prices')
                ->whereIn('product_id', array_column($products, 'id'))
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();
            foreach ($variantPrices as $variantPrice) {
                $pricesByProduct[(int) $variantPrice['product_id']][] = [
                    'size' => $variantPrice['size'],
                    'color' => $variantPrice['color'],
                    'price' => (float) $variantPrice['price'],
                ];
            }
        }

        foreach ($products as &$product) {
            $product['color_options'] = array_values(array_filter(
                array_map('trim', explode(',', (string) ($product['color'] ?? ''))),
                static fn ($color) => $color !== ''
            ));
            $product['size_options'] = array_values(array_filter(
                array_map('trim', explode(',', (string) ($product['size'] ?? ''))),
                static fn ($size) => $size !== ''
            ));
            $product['images'] = array_values(array_unique(array_filter(array_merge(
                [$product['image'] ?? null],
                $galleryByProduct[(int) $product['id']] ?? []
            ))));
            $product['variant_stocks'] = $variantsByProduct[(int) $product['id']] ?? [];
            $product['variant_prices'] = $pricesByProduct[(int) $product['id']] ?? [];
            $priceByVariant = [];
            foreach ($product['variant_prices'] as $variantPrice) {
                $priceByVariant[json_encode([$variantPrice['size'] ?? '', $variantPrice['color'] ?? ''])] = $variantPrice['price'];
            }
            $combinationPrices = [];
            foreach ($product['size_options'] ?: [null] as $size) {
                foreach ($product['color_options'] ?: [null] as $color) {
                    $key = json_encode([$size ?? '', $color ?? '']);
                    $regularPrice = $priceByVariant[$key] ?? (float) $product['price'];
                    $combinationPrices[] = [
                        'regular' => $regularPrice,
                        'sale' => $this->discountedPrice($regularPrice, (float) ($product['discount_percent'] ?? 0)),
                    ];
                }
            }
            usort($combinationPrices, static fn ($first, $second) => $first['sale'] <=> $second['sale']);
            $product['starting_regular_price'] = $combinationPrices[0]['regular'] ?? (float) $product['price'];
            $product['starting_price'] = $combinationPrices[0]['sale'] ?? $this->discountedPrice((float) $product['price'], (float) ($product['discount_percent'] ?? 0));
            $product['category_name'] = $categoryNames[(int) $product['category_id']] ?? null;
            if ($product['category_name'] !== null) {
                $shopCategories[(int) $product['category_id']] = [
                    'id' => (int) $product['category_id'],
                    'name' => $product['category_name'],
                ];
            }
        }
        unset($product);

        return view('customer/shop', [
            'products' => $products,
            'shopCategories' => array_values($shopCategories),
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));
        $product = (new ProductModel())->find($productId);

        if (!$product || $product['status'] !== 'active') {
            return redirect()->to('/')->with('error', 'Produk tidak tersedia.');
        }

        $colorOptions = array_values(array_filter(
            array_map('trim', explode(',', (string) ($product['color'] ?? ''))),
            static fn ($color) => $color !== ''
        ));
        $selectedColor = trim((string) $this->request->getPost('color'));
        if ($colorOptions !== [] && !in_array($selectedColor, $colorOptions, true)) {
            return redirect()->to('/customer/shop')->with('error', 'Pilih warna sepatu yang tersedia.');
        }
        if ($colorOptions === []) {
            $selectedColor = null;
        }

        $sizeOptions = array_values(array_filter(
            array_map('trim', explode(',', (string) ($product['size'] ?? ''))),
            static fn ($size) => $size !== ''
        ));
        $selectedSize = trim((string) $this->request->getPost('size'));
        if ($sizeOptions !== [] && !in_array($selectedSize, $sizeOptions, true)) {
            return redirect()->to('/customer/shop')->with('error', 'Pilih ukuran sepatu yang tersedia.');
        }
        if ($sizeOptions === []) {
            $selectedSize = null;
        }

        $cartId = $this->cartId();
        $db = db_connect();
        $hasVariantStock = (new ProductVariantModel())->where('product_id', $productId)->countAllResults() > 0;
        $availableStock = (int) $product['stock'];
        if ($hasVariantStock) {
            $variant = (new ProductVariantModel())
                ->where('product_id', $productId)
                ->where('size', $selectedSize)
                ->where('color', $selectedColor)
                ->first();
            if (!$variant) {
                return redirect()->to('/customer/shop')->with('error', 'Kombinasi ukuran dan warna tidak tersedia.');
            }
            $availableStock = (int) $variant['stock'];
        }

        $existingQuery = $db->table('cart_items')
            ->where(['cart_id' => $cartId, 'product_id' => $productId]);
        $existingQuery->where('color', $selectedColor);
        $existingQuery->where('size', $selectedSize);
        $existing = $existingQuery->get()->getRowArray();

        $cartQuantityQuery = $db->table('cart_items')
            ->selectSum('quantity', 'total_quantity')
            ->where(['cart_id' => $cartId, 'product_id' => $productId]);
        if ($hasVariantStock) {
            $cartQuantityQuery->where('color', $selectedColor)->where('size', $selectedSize);
        }
        $cartQuantity = $cartQuantityQuery->get()->getRow()->total_quantity;
        if ((int) $cartQuantity + $quantity > $availableStock) {
            return redirect()->to('/customer/shop')->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $newQuantity = $existing ? (int) $existing['quantity'] + $quantity : $quantity;

        if ($existing) {
            $db->table('cart_items')->where('id', $existing['id'])->update(['quantity' => $newQuantity]);
        } else {
            $db->table('cart_items')->insert([
                'cart_id' => $cartId,
                'product_id' => $productId,
                'color' => $selectedColor,
                'size' => $selectedSize,
                'quantity' => $newQuantity,
            ]);
        }

        return redirect()->to('/customer/cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $quantity = max(1, (int) $this->request->getPost('quantity'));
        $db = db_connect();
        $cartId = $this->cartId();
        $item = null;
        foreach ($this->cartItems($cartId) as $cartItem) {
            if ((int) $cartItem['id'] === $itemId) {
                $item = $cartItem;
                break;
            }
        }

        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $otherQuantityQuery = $db->table('cart_items')
            ->selectSum('quantity', 'total_quantity')
            ->where(['cart_id' => $cartId, 'product_id' => $item['product_id']])
            ->where('id !=', $itemId);
        if ((int) $item['has_variant_stock'] === 1) {
            $otherQuantityQuery->where('color', $item['selected_color'])->where('size', $item['selected_size']);
        }
        $otherQuantity = $otherQuantityQuery->get()->getRow()->total_quantity;

        if ((int) $otherQuantity + $quantity > (int) $item['stock']) {
            return redirect()->to('/customer/cart')->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $db->table('cart_items')->where(['id' => $itemId, 'cart_id' => $cartId])->update(['quantity' => $quantity]);
        return redirect()->to('/customer/cart');
    }

    public function remove(int $itemId)
    {
        db_connect()->table('cart_items')
            ->where(['id' => $itemId, 'cart_id' => $this->cartId()])
            ->delete();
        return redirect()->to('/customer/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function buyNow()
    {
        session()->remove('buy_now');

        $productIdInput = $this->request->getPost('product_id');
        $quantityInput = $this->request->getPost('quantity');
        $productId = filter_var(is_scalar($productIdInput) ? $productIdInput : null, FILTER_VALIDATE_INT);
        $quantity = filter_var(is_scalar($quantityInput) ? $quantityInput : null, FILTER_VALIDATE_INT);
        $color = $this->request->getPost('color');
        $size = $this->request->getPost('size');
        $item = $this->selectedProduct(
            $productId === false ? 0 : $productId,
            $quantity === false ? 0 : $quantity,
            is_string($color) ? $color : null,
            is_string($size) ? $size : null
        );

        if (!$item) {
            return redirect()->to('/customer/shop')->with('error', 'Produk, jumlah, ukuran, atau warna tidak tersedia.');
        }

        session()->set('buy_now', [
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'color' => $item['selected_color'],
            'size' => $item['selected_size'],
        ]);

        return redirect()->to('/customer/checkout?buy_now=1');
    }

    public function checkout()
    {
        $buyNow = $this->request->getGet('buy_now') === '1';
        if ($buyNow) {
            $selection = session()->get('buy_now');
            if (!is_array($selection)) {
                return redirect()->to('/customer/shop')->with('error', 'Pilih produk untuk dibeli terlebih dahulu.');
            }

            $item = $this->selectedProduct(
                (int) ($selection['product_id'] ?? 0),
                (int) ($selection['quantity'] ?? 0),
                isset($selection['color']) ? (string) $selection['color'] : null,
                isset($selection['size']) ? (string) $selection['size'] : null
            );
            if (!$item) {
                session()->remove('buy_now');
                return redirect()->to('/customer/shop')->with('error', 'Produk atau variannya sudah tidak tersedia.');
            }

            $items = [$item];
        } else {
            $items = $this->cartItems($this->cartId());
        }

        if ($items === []) {
            return redirect()->to('/customer/cart')->with('error', 'Keranjang masih kosong.');
        }

        $total = array_reduce($items, static fn ($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $user = (new UserModel())->find(session()->get('user_id'));
        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        $profileAddress = trim((string) ($user['address'] ?? ''));
        if ($profileAddress === '') {
            return redirect()->to('/customer/profile')
                ->with('profile_error', 'Lengkapi alamat profil sebelum membuat pesanan.');
        }

        return view('customer/checkout', [
            'items' => $items,
            'total' => $total,
            'profileAddress' => $profileAddress,
            'buyNow' => $buyNow,
            'whatsapp' => $user['whatsapp'] ?? null,
            'mapUrl' => $user['map_url'] ?? null,
            'paymentMethods' => (new PaymentMethodModel())->getMethods(),
        ]);
    }

    public function processCheckout()
    {
        $buyNow = $this->request->getPost('buy_now') === '1';
        $paymentCode = trim((string) $this->request->getPost('payment_method'));
        $paymentMethods = (new PaymentMethodModel())->getMethods();
        $paymentMethod = $paymentMethods[$paymentCode] ?? null;
        if (
            $paymentMethod === null
            || !$paymentMethod['enabled']
            || (in_array($paymentMethod['type'], ['bank', 'ewallet'], true) && $paymentMethod['account_number'] === '')
        ) {
            $message = $paymentMethod !== null && $paymentMethod['type'] === 'bank'
                ? 'Rekening bank belum tersedia. Silakan pilih e-wallet atau COD.'
                : 'Pilih metode pembayaran yang tersedia.';
            return redirect()->back()->with('error', $message);
        }

        $requiresProof = in_array($paymentMethod['type'], ['bank', 'ewallet'], true);

        $user = (new UserModel())->find(session()->get('user_id'));
        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        $address = trim((string) ($user['address'] ?? ''));
        if ($address === '') {
            return redirect()->to('/customer/profile')
                ->with('profile_error', 'Lengkapi alamat profil sebelum membuat pesanan.');
        }
        $shippingDetails = [
            'province' => $user['province'] ?? null,
            'city' => $user['city'] ?? null,
            'district' => $user['district'] ?? null,
            'village' => $user['village'] ?? null,
            'address_description' => $user['address_description'] ?? null,
            'whatsapp' => $user['whatsapp'] ?? null,
            'map_url' => $user['map_url'] ?? null,
        ];

        $cartId = null;
        if ($buyNow) {
            $selection = session()->get('buy_now');
            if (!is_array($selection)) {
                return redirect()->to('/customer/shop')->with('error', 'Pilih produk untuk dibeli terlebih dahulu.');
            }

            $item = $this->selectedProduct(
                (int) ($selection['product_id'] ?? 0),
                (int) ($selection['quantity'] ?? 0),
                isset($selection['color']) ? (string) $selection['color'] : null,
                isset($selection['size']) ? (string) $selection['size'] : null
            );
            if (!$item) {
                session()->remove('buy_now');
                return redirect()->to('/customer/shop')->with('error', 'Produk atau variannya sudah tidak tersedia.');
            }
            $items = [$item];
        } else {
            $cartId = $this->cartId();
            $items = $this->cartItems($cartId);
        }

        if ($items === []) {
            return redirect()->to('/customer/cart')->with('error', 'Keranjang masih kosong.');
        }

        $total = array_reduce($items, static fn ($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $variantQuantities = [];
        $productQuantities = [];
        $availableVariantStocks = [];
        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $productQuantities[$productId] = ($productQuantities[$productId] ?? 0) + $quantity;

            if ((int) ($item['has_variant_stock'] ?? 0) === 1) {
                if (empty($item['variant_id'])) {
                    $redirectPath = $buyNow ? '/customer/shop' : '/customer/cart';
                    return redirect()->to($redirectPath)->with('error', 'Varian di keranjang sudah tidak tersedia.');
                }
                $variantId = (int) $item['variant_id'];
                $variantQuantities[$variantId] = ($variantQuantities[$variantId] ?? 0) + $quantity;
                $availableVariantStocks[$variantId] = (int) $item['stock'];
            }
        }

        foreach ($variantQuantities as $variantId => $quantity) {
            if ($quantity > $availableVariantStocks[$variantId]) {
                $redirectPath = $buyNow ? '/customer/shop' : '/customer/cart';
                return redirect()->to($redirectPath)->with('error', 'Stok varian berubah. Periksa kembali jumlah di keranjang.');
            }
        }

        $db = db_connect();
        $db->transStart();

        foreach ($variantQuantities as $variantId => $quantity) {
            $db->table('product_variants')
                ->where('id', $variantId)
                ->where('stock >=', $quantity)
                ->set('stock', 'stock-' . $quantity, false)
                ->update();

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                $redirectPath = $buyNow ? '/customer/shop' : '/customer/cart';
                return redirect()->to($redirectPath)->with('error', 'Stok varian berubah. Periksa kembali jumlah di keranjang.');
            }
        }

        foreach ($productQuantities as $productId => $quantity) {
            $db->table('products')
                ->where('id', $productId)
                ->where('stock >=', $quantity)
                ->set('stock', 'stock-' . $quantity, false)
                ->update();

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                $redirectPath = $buyNow ? '/customer/shop' : '/customer/cart';
                return redirect()->to($redirectPath)->with('error', 'Stok produk berubah. Periksa kembali jumlah di keranjang.');
            }
        }

        try {
            $orderModel = new OrderModel();
            $orderId = $orderModel->insert([
                'user_id' => session()->get('user_id'),
                'invoice' => 'SP-' . date('YmdHis'),
                'total' => $total,
                'address' => $address,
                ...$shippingDetails,
                'payment_method' => $paymentCode,
                'payment_status' => $requiresProof ? 'awaiting_proof' : 'not_required',
                'status' => 'pending',
            ], true);

            foreach ($items as $item) {
                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'color' => $item['selected_color'],
                    'size' => $item['selected_size'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            if (!$buyNow) {
                $db->table('cart_items')->where('cart_id', $cartId)->delete();
            }
            $db->transComplete();
        } catch (\Throwable $exception) {
            $db->transRollback();
            throw $exception;
        }

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Checkout gagal. Silakan coba lagi.');
        }

        if ($buyNow) {
            session()->remove('buy_now');
        }

        if ($requiresProof) {
            return redirect()->to('/customer/orders/' . $orderId)
                ->with('success', 'Pesanan dibuat. Silakan unggah bukti pembayaran untuk menunggu konfirmasi penjual.');
        }

        $successMessage = 'Pesanan berhasil dibuat.';
        return redirect()->to('/customer/orders')->with('success', $successMessage);
    }
}