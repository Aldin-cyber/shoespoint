<?php
$initialVariantRows = old('variants');
if (!is_array($initialVariantRows) || $initialVariantRows === []) {
    $initialVariantRows = $productVariants ?? [];
}
$variantStockEnabled = (string) old('manage_variant_stock', !empty($manageVariantStock) ? '1' : '') === '1';
$initialVariantPrices = old('variant_prices');
if (!is_array($initialVariantPrices)) {
    $initialVariantPrices = $variantPrices ?? [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $product ? 'Edit Produk' : 'Tambah Produk' ?> - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'products']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'products']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4"><p class="text-secondary mb-1">Inventori toko</p><h1 class="admin-page-title h2 mb-0"><?= $product ? 'Edit Produk' : 'Tambah Produk' ?></h1></div>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger" data-swal="error"><?php foreach (session()->getFlashdata('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?></div>
        <?php endif; ?>
        <section class="admin-card bg-white p-4">
            <form id="productForm" action="<?= $product ? base_url('admin/products/edit/' . $product['id']) : base_url('admin/products/create') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label fw-semibold" for="name">Nama produk</label><input id="name" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required></div>
                    <div class="col-md-4"><label class="form-label fw-semibold" for="category">Kategori</label><select id="category" name="category_id" class="form-select" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= esc($category['id']) ?>" <?= old('category_id', $product['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-3"><label class="form-label fw-semibold" for="price">Harga dasar</label><input id="price" type="number" min="0.01" step="0.01" name="price" class="form-control" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required></div>
                    <div class="col-md-3"><label class="form-label fw-semibold" for="discountPercent">Potongan harga (%)</label><input id="discountPercent" type="number" min="0" max="100" step="0.01" name="discount_percent" class="form-control" value="<?= esc(old('discount_percent', $product['discount_percent'] ?? '0')) ?>" required><small class="text-secondary">Masukkan 0 jika tidak ada potongan.</small></div>
                    <div class="col-md-4"><label class="form-label fw-semibold" for="stock">Stok total</label><input id="stock" type="number" min="0" name="stock" class="form-control" value="<?= esc(old('stock', $product['stock'] ?? '')) ?>" required><small class="text-secondary">Jika stok varian aktif, total dihitung otomatis.</small></div>
                    <div class="col-md-4"><label class="form-label fw-semibold" for="size">Pilihan ukuran</label><textarea id="size" name="size" class="form-control" rows="2" maxlength="1000" placeholder="Contoh: 39, 40, 41, 42"><?= esc(old('size', $product['size'] ?? '')) ?></textarea><small class="text-secondary">Pisahkan setiap ukuran dengan koma.</small></div>
                    <div class="col-md-4"><label class="form-label fw-semibold" for="color">Pilihan warna sepatu</label><textarea id="color" name="color" class="form-control" rows="2" maxlength="1000" placeholder="Pisahkan dengan koma, contoh: Hitam, Putih, Merah"><?= esc(old('color', $product['color'] ?? '')) ?></textarea><small class="text-secondary">Pisahkan setiap pilihan warna dengan koma.</small></div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="manageVariantStock" name="manage_variant_stock" value="1" <?= $variantStockEnabled ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="manageVariantStock">Atur stok untuk setiap kombinasi ukuran dan warna</label>
                        </div>
                        <small class="text-secondary">Aktifkan untuk menentukan stok tiap varian. Kombinasi yang tidak tersedia dapat diberi stok 0.</small>
                        <div id="variantStockEditor" class="mt-3 d-none" data-existing-variants="<?= esc(json_encode(array_values($initialVariantRows), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>">
                            <div id="variantStockEmpty" class="alert alert-info py-2 d-none mb-2">Tambahkan pilihan ukuran dan/atau warna untuk mengatur stok varian.</div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead class="table-light"><tr><th>Ukuran</th><th>Warna</th><th style="width:180px">Stok</th></tr></thead>
                                    <tbody id="variantStockRows"></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="border rounded-3 p-3">
                                <h2 class="h6 fw-semibold mb-1">Harga khusus per kombinasi</h2>
                                <p class="small text-secondary mb-3">Isi jika harga berbeda. Kosongkan agar memakai harga dasar. Potongan harga berlaku untuk harga dasar maupun harga khusus.</p>
                                <div id="variantPriceEditor" data-existing-prices="<?= esc(json_encode(array_values($initialVariantPrices), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>">
                                    <div id="variantPriceEmpty" class="alert alert-info py-2 d-none mb-2">Tambahkan pilihan ukuran dan/atau warna untuk mengatur harga khusus.</div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered align-middle mb-0">
                                            <thead class="table-light"><tr><th>Ukuran</th><th>Warna</th><th style="width:220px">Harga khusus (Rp)</th></tr></thead>
                                            <tbody id="variantPriceRows"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8"><label class="form-label fw-semibold" for="description">Deskripsi</label><textarea id="description" name="description" class="form-control" rows="4"><?= esc(old('description', $product['description'] ?? '')) ?></textarea></div>
                    <div class="col-md-4"><label class="form-label fw-semibold" for="status">Status</label><select id="status" name="status" class="form-select"><option value="active" <?= old('status', $product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= old('status', $product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tidak aktif</option></select></div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="image">Foto utama produk</label>
                        <input id="image" type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-secondary">JPG, PNG, atau WEBP; maksimal 2 MB.</small>
                        <?php if (!empty($product['image'])): ?>
                            <div class="mt-2"><img src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>" alt="Foto utama produk" style="width:120px;height:90px;object-fit:cover;border-radius:8px"></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="images">Foto tambahan produk</label>
                        <input id="images" type="file" name="images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
                        <small class="text-secondary">Pilih beberapa JPG, PNG, atau WEBP sekaligus. Maksimal 5 foto total per produk, termasuk foto utama (2 MB per foto).</small>
                    </div>
                    <?php if (!empty($productImages)): ?>
                        <div class="col-12">
                            <p class="form-label fw-semibold mb-2">Foto tambahan saat ini</p>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($productImages as $productImage): ?>
                                    <label class="border rounded-3 p-2 text-center">
                                        <img src="<?= base_url('uploads/products/' . rawurlencode($productImage['image_name'])) ?>" alt="Foto tambahan produk" style="width:120px;height:90px;object-fit:cover;border-radius:6px">
                                        <span class="d-block small mt-2"><input type="checkbox" name="remove_images[]" value="<?= esc($productImage['id']) ?>"> Hapus foto</span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2 mt-4"><button class="btn btn-dark">Simpan Produk</button><a class="btn btn-outline-secondary" href="<?= base_url('admin/products') ?>">Batal</a></div>
            </form>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productForm');
    const sizeInput = document.getElementById('size');
    const colorInput = document.getElementById('color');
    const stockInput = document.getElementById('stock');
    const manageInput = document.getElementById('manageVariantStock');
    const editor = document.getElementById('variantStockEditor');
    const rowsContainer = document.getElementById('variantStockRows');
    const emptyMessage = document.getElementById('variantStockEmpty');
    const priceEditor = document.getElementById('variantPriceEditor');
    const priceRowsContainer = document.getElementById('variantPriceRows');
    const priceEmptyMessage = document.getElementById('variantPriceEmpty');
    if (!form || !sizeInput || !colorInput || !stockInput || !manageInput || !editor || !rowsContainer || !priceEditor || !priceRowsContainer) return;

    const savedVariants = JSON.parse(editor.dataset.existingVariants || '[]');
    const savedPrices = JSON.parse(priceEditor.dataset.existingPrices || '[]');

    const variantKey = function (size, color) {
        return JSON.stringify([size || '', color || '']);
    };
    const stockByVariant = new Map(savedVariants.map(function (variant) {
        return [variantKey(variant.size, variant.color), Number(variant.stock) || 0];
    }));
    const priceByVariant = new Map(savedPrices.map(function (variant) {
        return [variantKey(variant.size, variant.color), variant.price === null || variant.price === '' ? '' : String(variant.price)];
    }));
    const parseOptions = function (value) {
        return Array.from(new Set(value.split(',').map(function (option) {
            return option.trim();
        }).filter(Boolean)));
    };
    const readCurrentStocks = function () {
        rowsContainer.querySelectorAll('tr[data-size][data-color]').forEach(function (row) {
            const input = row.querySelector('input[type="number"]');
            if (input) stockByVariant.set(variantKey(row.dataset.size, row.dataset.color), Number(input.value) || 0);
        });
    };
    const updateTotal = function () {
        let total = 0;
        rowsContainer.querySelectorAll('input[type="number"]').forEach(function (input) {
            total += Number(input.value) || 0;
        });
        stockInput.value = String(total);
    };
    const applyMode = function () {
        const enabled = manageInput.checked;
        editor.classList.toggle('d-none', !enabled);
        stockInput.readOnly = enabled;
        if (enabled) updateTotal();
    };
    const appendCell = function (row, value, fieldName, index) {
        const cell = document.createElement('td');
        const label = document.createElement('span');
        label.textContent = value || (fieldName === 'size' ? 'Tanpa ukuran' : 'Tanpa warna');
        cell.appendChild(label);
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'variants[' + index + '][' + fieldName + ']';
        hidden.value = value;
        cell.appendChild(hidden);
        row.appendChild(cell);
    };
    const renderRows = function () {
        readCurrentStocks();
        const sizes = parseOptions(sizeInput.value);
        const colors = parseOptions(colorInput.value);
        const combinations = [];
        (sizes.length ? sizes : ['']).forEach(function (size) {
            (colors.length ? colors : ['']).forEach(function (color) {
                if (size || color) combinations.push({ size: size, color: color });
            });
        });

        rowsContainer.replaceChildren();
        combinations.forEach(function (variant, index) {
            const row = document.createElement('tr');
            row.dataset.size = variant.size;
            row.dataset.color = variant.color;
            appendCell(row, variant.size, 'size', index);
            appendCell(row, variant.color, 'color', index);
            const stockCell = document.createElement('td');
            const stock = document.createElement('input');
            stock.type = 'number';
            stock.min = '0';
            stock.max = '2147483647';
            stock.step = '1';
            stock.required = true;
            stock.className = 'form-control form-control-sm';
            stock.name = 'variants[' + index + '][stock]';
            stock.value = String(stockByVariant.get(variantKey(variant.size, variant.color)) || 0);
            stock.addEventListener('input', updateTotal);
            stockCell.appendChild(stock);
            row.appendChild(stockCell);
            rowsContainer.appendChild(row);
        });

        emptyMessage.classList.toggle('d-none', combinations.length > 0);
        if (manageInput.checked) updateTotal();
    };
    const readCurrentPrices = function () {
        priceRowsContainer.querySelectorAll('tr[data-size][data-color]').forEach(function (row) {
            const input = row.querySelector('input[type="number"]');
            if (input) priceByVariant.set(variantKey(row.dataset.size, row.dataset.color), input.value);
        });
    };
    const renderPriceRows = function () {
        readCurrentPrices();
        const sizes = parseOptions(sizeInput.value);
        const colors = parseOptions(colorInput.value);
        const combinations = [];
        (sizes.length ? sizes : [null]).forEach(function (size) {
            (colors.length ? colors : [null]).forEach(function (color) {
                if (size || color) combinations.push({ size: size, color: color });
            });
        });

        priceRowsContainer.replaceChildren();
        combinations.forEach(function (variant, index) {
            const row = document.createElement('tr');
            row.dataset.size = variant.size || '';
            row.dataset.color = variant.color || '';
            ['size', 'color'].forEach(function (fieldName) {
                const cell = document.createElement('td');
                const value = variant[fieldName] || '';
                const label = document.createElement('span');
                label.textContent = value || (fieldName === 'size' ? 'Tanpa ukuran' : 'Tanpa warna');
                cell.appendChild(label);
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'variant_prices[' + index + '][' + fieldName + ']';
                hidden.value = value;
                cell.appendChild(hidden);
                row.appendChild(cell);
            });

            const priceCell = document.createElement('td');
            const priceInput = document.createElement('input');
            priceInput.type = 'number';
            priceInput.min = '0.01';
            priceInput.step = '0.01';
            priceInput.placeholder = 'Gunakan harga dasar';
            priceInput.className = 'form-control form-control-sm';
            priceInput.name = 'variant_prices[' + index + '][price]';
            priceInput.value = priceByVariant.get(variantKey(variant.size, variant.color)) || '';
            priceInput.addEventListener('input', function () {
                priceByVariant.set(variantKey(variant.size, variant.color), priceInput.value);
            });
            priceCell.appendChild(priceInput);
            row.appendChild(priceCell);
            priceRowsContainer.appendChild(row);
        });
        priceEmptyMessage.classList.toggle('d-none', combinations.length > 0);
    };

    sizeInput.addEventListener('input', renderRows);
    colorInput.addEventListener('input', renderRows);
    sizeInput.addEventListener('input', renderPriceRows);
    colorInput.addEventListener('input', renderPriceRows);
    manageInput.addEventListener('change', applyMode);
    renderRows();
    renderPriceRows();
    applyMode();
});
</script>
</body>
</html>
