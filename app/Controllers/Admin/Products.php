<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Models\ProductVariantPriceModel;

class Products extends BaseController
{
    private const MAX_PRODUCT_IMAGES = 5;
    private const MAX_IMAGE_SIZE_BYTES = 2097152;
    private const MAX_STOCK = 2147483647;

    public function index()
    {
        $products = (new ProductModel())->orderBy('id', 'DESC')->findAll();
        $categories = (new CategoryModel())->findAll();
        return view('admin/products', ['products' => $products, 'categories' => $categories]);
    }

    public function create()
    {
        if ($this->request->is('post')) {
            return $this->saveProduct();
        }

        return view('admin/product_form', [
            'product' => null,
            'categories' => (new CategoryModel())->findAll(),
            'productImages' => [],
            'productVariants' => [],
            'variantPrices' => [],
            'manageVariantStock' => false,
        ]);
    }

    public function edit(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            return $this->saveProduct($productModel, $product);
        }

        $productVariants = (new ProductVariantModel())
            ->where('product_id', $id)
            ->orderBy('size', 'ASC')
            ->orderBy('color', 'ASC')
            ->findAll();

        return view('admin/product_form', [
            'product' => $product,
            'categories' => (new CategoryModel())->findAll(),
            'productImages' => (new ProductImageModel())->where('product_id', $id)->orderBy('id', 'ASC')->findAll(),
            'productVariants' => $productVariants,
            'variantPrices' => (new ProductVariantPriceModel())->where('product_id', $id)->findAll(),
            'manageVariantStock' => $productVariants !== [],
        ]);
    }

    private function saveProduct(?ProductModel $model = null, ?array $old = null)
    {
        $model ??= new ProductModel();
        $rules = [
            'name' => 'required|min_length[3]',
            'price' => 'required|decimal',
            'discount_percent' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            'stock' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[' . self::MAX_STOCK . ']',
            'category_id' => 'required|integer',
            'color' => 'permit_empty|max_length[1000]',
            'size' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $colorOptions = array_values(array_unique(array_filter(
            array_map('trim', explode(',', (string) $this->request->getPost('color'))),
            static fn ($color) => $color !== ''
        )));
        foreach ($colorOptions as $colorOption) {
            if (strlen($colorOption) > 100) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['color' => 'Setiap pilihan warna maksimal 100 karakter.']);
            }
        }

        $sizeOptions = array_values(array_unique(array_filter(
            array_map('trim', explode(',', (string) $this->request->getPost('size'))),
            static fn ($size) => $size !== ''
        )));
        foreach ($sizeOptions as $sizeOption) {
            if (strlen($sizeOption) > 100) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', ['size' => 'Setiap pilihan ukuran maksimal 100 karakter.']);
            }
        }

        $manageVariantStockInput = $this->request->getPost('manage_variant_stock');
        if ($manageVariantStockInput !== null && $manageVariantStockInput !== '1') {
            return redirect()->back()->withInput()->with('errors', [
                'manage_variant_stock' => 'Pilihan pengelolaan stok varian tidak valid.',
            ]);
        }

        $manageVariantStock = $manageVariantStockInput === '1';
        $variantRows = [];
        $variantTotalStock = (int) $this->request->getPost('stock');
        if ($manageVariantStock) {
            $parsedVariants = $this->parseVariantStockRows(
                $sizeOptions,
                $colorOptions,
                $this->request->getPost('variants')
            );
            if (isset($parsedVariants['error'])) {
                return redirect()->back()->withInput()->with('errors', [
                    'variants' => $parsedVariants['error'],
                ]);
            }
            $variantRows = $parsedVariants['rows'];
            $variantTotalStock = $parsedVariants['total'];
        }

        $parsedVariantPrices = $this->parseVariantPrices(
            $sizeOptions,
            $colorOptions,
            $this->request->getPost('variant_prices')
        );
        if (isset($parsedVariantPrices['error'])) {
            return redirect()->back()->withInput()->with('errors', [
                'variant_prices' => $parsedVariantPrices['error'],
            ]);
        }

        $primaryImage = $this->request->getFile('image');
        $replacePrimaryImage = $primaryImage && $primaryImage->getError() !== UPLOAD_ERR_NO_FILE;
        if ($replacePrimaryImage && !$this->isValidProductImage($primaryImage)) {
            return redirect()->back()->withInput()->with('errors', [
                'image' => 'Foto utama harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.',
            ]);
        }

        $galleryFiles = [];
        foreach ($this->request->getFileMultiple('images') ?? [] as $galleryFile) {
            if ($galleryFile->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (!$this->isValidProductImage($galleryFile)) {
                return redirect()->back()->withInput()->with('errors', [
                    'images' => 'Setiap foto tambahan harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.',
                ]);
            }
            $galleryFiles[] = $galleryFile;
        }

        $imageModel = new ProductImageModel();
        $existingImages = $old
            ? $imageModel->where('product_id', $old['id'])->findAll()
            : [];
        $existingById = [];
        foreach ($existingImages as $existingImage) {
            $existingById[(int) $existingImage['id']] = $existingImage;
        }

        $removeInput = $this->request->getPost('remove_images');
        if ($removeInput !== null && !is_array($removeInput)) {
            return redirect()->back()->withInput()->with('errors', ['images' => 'Pilihan foto yang dihapus tidak valid.']);
        }

        $removeIds = [];
        foreach ($removeInput ?? [] as $rawId) {
            $imageId = filter_var($rawId, FILTER_VALIDATE_INT);
            if ($imageId === false || !isset($existingById[$imageId])) {
                return redirect()->back()->withInput()->with('errors', ['images' => 'Pilihan foto yang dihapus tidak valid.']);
            }
            $removeIds[$imageId] = true;
        }

        $totalImageCount = count($existingImages) - count($removeIds) + count($galleryFiles);
        if ($replacePrimaryImage || !empty($old['image'] ?? null)) {
            $totalImageCount++;
        }
        if ($totalImageCount > self::MAX_PRODUCT_IMAGES) {
            return redirect()->back()->withInput()->with('errors', [
                'images' => 'Maksimal ' . self::MAX_PRODUCT_IMAGES . ' foto total untuk setiap produk, termasuk foto utama.',
            ]);
        }

        $hasUploads = $replacePrimaryImage || $galleryFiles !== [];
        $uploadPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        if ($hasUploads && !is_dir($uploadPath) && !mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
            throw new \RuntimeException('Folder upload produk tidak dapat dibuat.');
        }

        $oldPrimaryImage = $old['image'] ?? null;
        $imageName = $oldPrimaryImage;
        $movedImages = [];
        $removedImages = [];
        $db = db_connect();
        $db->transBegin();

        if ($replacePrimaryImage) {
            $imageName = $primaryImage->getRandomName();
            $primaryImage->move($uploadPath, $imageName);
            $movedImages[] = $imageName;
        }

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name' => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price' => (float) $this->request->getPost('price'),
            'discount_percent' => (float) $this->request->getPost('discount_percent'),
            'stock' => $variantTotalStock,
            'size' => $sizeOptions ? implode(', ', $sizeOptions) : null,
            'color' => $colorOptions ? implode(', ', $colorOptions) : null,
            'image' => $imageName,
            'status' => $this->request->getPost('status') === 'active' ? 'active' : 'inactive',
        ];

        if ($old) {
            $productId = (int) $old['id'];
            $saved = $model->update($productId, $data);
        } else {
            $insertedId = $model->insert($data, true);
            $productId = $insertedId ? (int) $insertedId : 0;
            $saved = $productId > 0;
        }

        if (!$saved) {
            $db->transRollback();
            $this->deleteProductImageFiles($movedImages);
            throw new \RuntimeException('Produk tidak dapat disimpan.');
        }

        if ($old) {
            $db->table('product_variants')->where('product_id', $productId)->delete();
        }
        foreach ($variantRows as $variantRow) {
            if (!$db->table('product_variants')->insert([
                'product_id' => $productId,
                'size' => $variantRow['size'],
                'color' => $variantRow['color'],
                'stock' => $variantRow['stock'],
                'created_at' => date('Y-m-d H:i:s'),
            ])) {
                $db->transRollback();
                $this->deleteProductImageFiles($movedImages);
                throw new \RuntimeException('Stok varian produk tidak dapat disimpan.');
            }
        }

        if (!$db->table('product_variant_prices')->where('product_id', $productId)->delete()) {
            $db->transRollback();
            $this->deleteProductImageFiles($movedImages);
            throw new \RuntimeException('Harga varian lama tidak dapat diperbarui.');
        }
        foreach ($parsedVariantPrices['rows'] as $variantPrice) {
            if ($variantPrice['price'] === null) {
                continue;
            }
            if (!$db->table('product_variant_prices')->insert([
                'product_id' => $productId,
                'size' => $variantPrice['size'],
                'color' => $variantPrice['color'],
                'price' => $variantPrice['price'],
                'created_at' => date('Y-m-d H:i:s'),
            ])) {
                $db->transRollback();
                $this->deleteProductImageFiles($movedImages);
                throw new \RuntimeException('Harga varian produk tidak dapat disimpan.');
            }
        }

        foreach (array_keys($removeIds) as $imageId) {
            if (!$imageModel->delete($imageId)) {
                $db->transRollback();
                $this->deleteProductImageFiles($movedImages);
                throw new \RuntimeException('Foto produk tidak dapat dihapus.');
            }
            $removedImages[] = $existingById[$imageId]['image_name'];
        }

        foreach ($galleryFiles as $galleryFile) {
            $galleryImageName = $galleryFile->getRandomName();
            $galleryFile->move($uploadPath, $galleryImageName);
            $movedImages[] = $galleryImageName;

            if (!$imageModel->insert([
                'product_id' => $productId,
                'image_name' => $galleryImageName,
                'created_at' => date('Y-m-d H:i:s'),
            ])) {
                $db->transRollback();
                $this->deleteProductImageFiles($movedImages);
                throw new \RuntimeException('Foto tambahan tidak dapat disimpan.');
            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();
            $this->deleteProductImageFiles($movedImages);
            throw new \RuntimeException('Perubahan produk tidak dapat disimpan.');
        }
        $db->transCommit();

        if ($replacePrimaryImage && $oldPrimaryImage) {
            $this->deleteProductImageFile($oldPrimaryImage);
        }
        $this->deleteProductImageFiles($removedImages);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil disimpan.');
    }

    public function delete(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $imageModel = new ProductImageModel();
        $galleryImages = $imageModel->where('product_id', $id)->findAll();
        $db = db_connect();
        $db->transBegin();
        if (!$db->table('product_images')->where('product_id', $id)->delete()
            || !$db->table('product_variants')->where('product_id', $id)->delete()
            || !$db->table('product_variant_prices')->where('product_id', $id)->delete()
            || !$productModel->delete($id)
            || !$db->transStatus()) {
            $db->transRollback();
            throw new \RuntimeException('Produk tidak dapat dihapus.');
        }
        $db->transCommit();

        if (!empty($product['image'])) {
            $this->deleteProductImageFile($product['image']);
        }
        $this->deleteProductImageFiles(array_column($galleryImages, 'image_name'));

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }

    private function isValidProductImage(\CodeIgniter\HTTP\Files\UploadedFile $image): bool
    {
        return $image->isValid()
            && !$image->hasMoved()
            && $image->getSize() <= self::MAX_IMAGE_SIZE_BYTES
            && in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true);
    }

    private function parseVariantStockRows(array $sizeOptions, array $colorOptions, mixed $input): array
    {
        if ($sizeOptions === [] && $colorOptions === []) {
            return ['error' => 'Tambahkan pilihan ukuran atau warna sebelum mengatur stok varian.'];
        }

        if (!is_array($input)) {
            return ['error' => 'Stok setiap kombinasi ukuran dan warna wajib diisi.'];
        }

        $expected = [];
        foreach ($sizeOptions ?: [null] as $size) {
            foreach ($colorOptions ?: [null] as $color) {
                $key = json_encode([$size ?? '', $color ?? '']);
                $expected[$key] = ['size' => $size, 'color' => $color];
            }
        }

        if ($expected === [] || count($input) !== count($expected)) {
            return ['error' => 'Daftar stok varian tidak sesuai dengan pilihan ukuran dan warna.'];
        }

        $submitted = [];
        foreach ($input as $row) {
            if (!is_array($row)) {
                return ['error' => 'Data stok varian tidak valid.'];
            }

            $size = trim((string) ($row['size'] ?? ''));
            $color = trim((string) ($row['color'] ?? ''));
            $key = json_encode([$size, $color]);
            if (!isset($expected[$key]) || isset($submitted[$key])) {
                return ['error' => 'Kombinasi ukuran dan warna tidak valid atau terduplikasi.'];
            }

            $stock = filter_var($row['stock'] ?? null, FILTER_VALIDATE_INT);
            if ($stock === false || $stock < 0 || $stock > self::MAX_STOCK) {
                return ['error' => 'Stok setiap kombinasi harus berupa bilangan bulat dalam batas stok produk.'];
            }

            $submitted[$key] = (int) $stock;
        }

        if (count($submitted) !== count($expected)) {
            return ['error' => 'Stok harus diatur untuk semua kombinasi ukuran dan warna.'];
        }

        $rows = [];
        $total = 0;
        foreach ($expected as $key => $variant) {
            $stock = $submitted[$key];
            if ($total > self::MAX_STOCK - $stock) {
                return ['error' => 'Total stok varian terlalu besar.'];
            }
            $rows[] = [
                'size' => $variant['size'],
                'color' => $variant['color'],
                'stock' => $stock,
            ];
            $total += $stock;
        }

        return ['rows' => $rows, 'total' => $total];
    }

    private function parseVariantPrices(array $sizeOptions, array $colorOptions, mixed $input): array
    {
        if ($sizeOptions === [] && $colorOptions === []) {
            return ['rows' => []];
        }

        $expected = [];
        foreach ($sizeOptions ?: [null] as $size) {
            foreach ($colorOptions ?: [null] as $color) {
                $key = json_encode([$size ?? '', $color ?? '']);
                $expected[$key] = ['size' => $size, 'color' => $color];
            }
        }

        if ($expected === []) {
            return ['rows' => []];
        }
        if (!is_array($input) || count($input) !== count($expected)) {
            return ['error' => 'Harga kombinasi ukuran dan warna tidak sesuai dengan pilihan produk.'];
        }

        $submitted = [];
        foreach ($input as $row) {
            if (!is_array($row)) {
                return ['error' => 'Data harga varian tidak valid.'];
            }

            $size = trim((string) ($row['size'] ?? ''));
            $color = trim((string) ($row['color'] ?? ''));
            $key = json_encode([$size, $color]);
            if (!isset($expected[$key]) || isset($submitted[$key])) {
                return ['error' => 'Kombinasi harga ukuran dan warna tidak valid atau terduplikasi.'];
            }

            $rawPrice = trim((string) ($row['price'] ?? ''));
            $price = null;
            if ($rawPrice !== '') {
                if (!is_numeric($rawPrice) || !is_finite((float) $rawPrice) || (float) $rawPrice <= 0) {
                    return ['error' => 'Harga khusus varian harus berupa angka lebih besar dari 0 atau dikosongkan.'];
                }
                $price = round((float) $rawPrice, 2);
            }
            $submitted[$key] = $price;
        }

        if (count($submitted) !== count($expected)) {
            return ['error' => 'Harga harus dikirim untuk semua kombinasi ukuran dan warna.'];
        }

        $rows = [];
        foreach ($expected as $key => $variant) {
            $rows[] = [
                'size' => $variant['size'],
                'color' => $variant['color'],
                'price' => $submitted[$key],
            ];
        }
        return ['rows' => $rows];
    }

    private function deleteProductImageFiles(array $imageNames): void
    {
        foreach ($imageNames as $imageName) {
            $this->deleteProductImageFile((string) $imageName);
        }
    }

    private function deleteProductImageFile(string $imageName): void
    {
        if ($imageName === '' || basename($imageName) !== $imageName) {
            return;
        }

        $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR . $imageName;
        if (is_file($path) && !unlink($path)) {
            log_message('error', 'Unable to remove product image file: {file}', ['file' => $imageName]);
        }
    }
}