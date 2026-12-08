<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Belanja - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --shop-accent:var(--sp-brand); --shop-ink:var(--sp-ink); --shop-muted:var(--sp-muted); }
        body { background:var(--sp-page); color:var(--shop-ink); }
        .customer-navbar { background:var(--sp-surface); border-bottom:1px solid var(--sp-border); box-shadow:0 2px 12px rgba(17,24,39,.045); }
        .brand { font-size:21px; font-weight:800; letter-spacing:1.2px; color:var(--shop-accent); }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover, .customer-nav-link.active { color:var(--shop-accent)!important; }
        .shop-hero { position:relative; overflow:hidden; border:1px solid var(--sp-border); border-radius:20px; padding:2rem; background:linear-gradient(115deg,var(--sp-hero-start),var(--sp-hero-end)); }
        .shop-hero::after { content:""; position:absolute; width:220px; height:220px; right:-70px; top:-105px; border-radius:50%; background:rgba(255,255,255,.1); }
        .shop-eyebrow { color:var(--shop-accent); font-size:.75rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        .shop-hero-title { color:var(--shop-ink); font-size:clamp(1.7rem,3vw,2.4rem); font-weight:800; letter-spacing:-.04em; }
        .shop-hero > div { position:relative; z-index:1; }
        .shop-filter-panel { background:var(--sp-surface); border:1px solid var(--sp-border); border-radius:16px; box-shadow:0 6px 22px rgba(17,24,39,.055); }
        .shop-search-button, .btn-shop-primary { background:var(--shop-accent); border-color:var(--shop-accent); color:#fff; font-weight:700; }
        .shop-search-button:hover, .btn-shop-primary:hover { background:var(--sp-brand-dark); border-color:var(--sp-brand-dark); color:#fff; }
        .shop-category-list { display:flex; flex-wrap:wrap; gap:.5rem; }
        .shop-category-button { border:1px solid #e6e8ec; border-radius:999px; background:#fff; color:#555d68; padding:.45rem .9rem; font-size:.875rem; font-weight:600; transition:.15s ease; }
        .shop-category-button:hover, .shop-category-button.active { border-color:var(--shop-accent); background:var(--sp-brand-soft); color:var(--shop-accent); }
        .shop-product-card { border:1px solid var(--sp-border); border-radius:15px; overflow:hidden; transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .shop-product-card:hover { transform:translateY(-4px); border-color:var(--sp-brand); box-shadow:0 14px 28px rgba(109,40,217,.12)!important; }
        .shop-image-wrap { position:relative; overflow:hidden; background:#fff; }
        .product-img { height:220px; width:100%; object-fit:contain; background:#fff; transition:transform .25s ease; }
        .shop-product-card:hover .product-img { transform:scale(1.035); }
        .shop-category-badge { position:absolute; top:.75rem; left:.75rem; z-index:1; max-width:80%; padding:.3rem .6rem; border-radius:999px; background:var(--sp-brand-soft); color:var(--shop-accent); font-size:.7rem; font-weight:700; }
        .product-image-trigger { display:block; width:100%; padding:0; border:0; background:transparent; text-align:left; }
        .product-name-trigger { display:-webkit-box; min-height:2.7em; overflow:hidden; padding:0; border:0; background:transparent; color:var(--shop-ink); text-align:left; font-weight:650; line-height:1.35; -webkit-box-orient:vertical; -webkit-line-clamp:2; }
        .shop-card-meta { color:var(--shop-muted); font-size:.77rem; }
        .variant-options { display:flex; flex-wrap:wrap; gap:.5rem; }
        .variant-choice { display:inline-flex; align-items:center; justify-content:center; min-width:44px; padding:.45rem .75rem; border:1px solid #d4d4d8; border-radius:.5rem; background:#fff; cursor:pointer; }
        .btn-check:checked + .variant-choice { border-color:var(--sp-brand); background:var(--sp-brand); color:#fff; }
        .btn-check:focus-visible + .variant-choice { outline:3px solid var(--sp-focus); outline-offset:2px; }
        .product-options-modal form { display:flex; flex:1 1 auto; flex-direction:column; min-height:0; }
        .product-options-modal .modal-body { flex:1 1 auto; min-height:0; overflow-y:auto; overscroll-behavior:contain; }
        .product-description { white-space:pre-line; overflow-wrap:anywhere; }
        .price { color:var(--shop-accent); font-weight:800; }
        .shop-result-count { color:var(--shop-muted); font-size:.9rem; }
        @media (min-width:992px){ .align-lg-center{align-items:center} }
        @media (max-width:575.98px) { .shop-hero { padding:1.35rem; } .shop-hero-actions { width:100%; } .shop-hero-actions .btn { flex:1; } .product-img { height:175px; } .shop-category-list { flex-wrap:nowrap; overflow-x:auto; padding-bottom:.25rem; } .shop-category-button { flex:0 0 auto; } }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-4 py-lg-5">
    <section class="shop-hero d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <p class="shop-eyebrow mb-2">SHOESPOINT marketplace</p>
            <h1 class="shop-hero-title mb-2">Temukan sepatu favoritmu</h1>
            <p class="text-secondary mb-0">Cari, bandingkan pilihan, lalu pilih ukuran dan warna yang tersedia.</p>
        </div>
        <div class="shop-hero-actions d-flex gap-2 position-relative z-1">
            <a class="btn btn-outline-dark" href="<?= base_url('customer/orders') ?>">Pesanan Saya</a>
            <a class="btn btn-shop-primary" href="<?= base_url('customer/cart') ?>">Lihat Keranjang</a>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <section class="shop-filter-panel p-3 p-lg-4 mb-4" aria-label="Pencarian dan filter produk">
        <form id="shopSearchForm" class="row g-2 align-items-center">
            <div class="col-12 col-lg-5">
                <label class="visually-hidden" for="productSearch">Cari nama atau keterangan produk</label>
                <div class="input-group">
                    <input id="productSearch" type="search" class="form-control" placeholder="Cari sepatu, warna, ukuran..." autocomplete="off">
                    <button class="btn shop-search-button" type="submit">Cari</button>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <label class="visually-hidden" for="minPrice">Harga minimum</label>
                <input id="minPrice" type="number" min="0" class="form-control" placeholder="Harga min.">
            </div>
            <div class="col-6 col-lg-2">
                <label class="visually-hidden" for="maxPrice">Harga maksimum</label>
                <input id="maxPrice" type="number" min="0" class="form-control" placeholder="Harga maks.">
            </div>
            <div class="col-12 col-lg-3">
                <label class="visually-hidden" for="sortProducts">Urutkan produk</label>
                <select id="sortProducts" class="form-select">
                    <option value="latest">Terbaru</option>
                    <option value="price-low">Harga terendah</option>
                    <option value="price-high">Harga tertinggi</option>
                    <option value="name">Nama A-Z</option>
                </select>
            </div>
        </form>
        <div class="shop-category-list mt-3" role="group" aria-label="Filter kategori produk">
            <button type="button" class="shop-category-button active" data-category-id="all" aria-pressed="true">Semua</button>
            <?php foreach ($shopCategories as $category): ?>
                <button type="button" class="shop-category-button" data-category-id="<?= esc($category['id']) ?>" aria-pressed="false"><?= esc($category['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span id="productResultCount" class="shop-result-count"><?= count($products) ?> produk ditemukan</span>
            <button id="clearShopFilters" type="button" class="btn btn-sm btn-link text-decoration-none p-0" style="color:var(--shop-accent)">Hapus filter</button>
        </div>
    </section>

    <div id="productGrid" class="row g-3 g-lg-4">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <?php $productImageList = $product['images'] ?? []; ?>
                <?php $salePrice = (float) ($product['starting_price'] ?? $product['price']); ?>
                <?php $regularPrice = (float) ($product['starting_regular_price'] ?? $product['price']); ?>
                <?php $searchableText = implode(' ', array_filter([
                    $product['name'],
                    $product['description'] ?? '',
                    $product['category_name'] ?? '',
                    $product['color'] ?? '',
                    $product['size'] ?? '',
                ], static fn ($value) => trim((string) $value) !== '')); ?>
                <div class="col-6 col-md-4 col-lg-3 shop-product" data-name="<?= esc($product['name'], 'attr') ?>" data-search="<?= esc($searchableText, 'attr') ?>" data-category-id="<?= esc($product['category_id'], 'attr') ?>" data-price="<?= esc($salePrice, 'attr') ?>" data-created="<?= esc(strtotime($product['created_at'] ?? '') ?: 0, 'attr') ?>" data-product-id="<?= esc($product['id'], 'attr') ?>">
                    <article class="card shop-product-card border-0 shadow-sm h-100">
                        <div class="shop-image-wrap">
                            <?php if (!empty($product['category_name'])): ?><span class="shop-category-badge"><?= esc($product['category_name']) ?></span><?php endif; ?>
                            <button class="product-image-trigger" type="button" data-bs-toggle="modal" data-bs-target="#productOptionsModal-<?= esc($product['id']) ?>" aria-label="Lihat detail <?= esc($product['name']) ?>">
                            <?php if ($productImageList): ?>
                                <img src="<?= base_url('uploads/products/' . rawurlencode($productImageList[0])) ?>" class="product-img" alt="<?= esc($product['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <span class="product-img d-flex align-items-center justify-content-center text-secondary">Belum ada foto</span>
                            <?php endif; ?>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <button class="product-name-trigger fw-bold mb-2" type="button" data-bs-toggle="modal" data-bs-target="#productOptionsModal-<?= esc($product['id']) ?>">
                                <?= esc($product['name']) ?>
                            </button>
                            <p class="price fs-5 mb-2">
                                <span>Rp <?= number_format($salePrice, 0, ',', '.') ?></span>
                                <?php if ($salePrice < $regularPrice): ?><del class="small text-secondary ms-1">Rp <?= number_format($regularPrice, 0, ',', '.') ?></del><?php endif; ?>
                                <?php if ((float) ($product['discount_percent'] ?? 0) > 0): ?><span class="badge text-bg-danger ms-1"><?= rtrim(rtrim(number_format((float) $product['discount_percent'], 2, ',', '.'), '0'), ',') ?>% OFF</span><?php endif; ?>
                            </p>
                            <div class="shop-card-meta d-flex justify-content-between gap-2 mb-3">
                                <span><?= esc(count($product['size_options'])) ?> pilihan ukuran</span>
                                <span>Stok <?= esc($product['stock']) ?></span>
                            </div>
                            <button class="btn btn-shop-primary w-100 mt-auto" type="button" data-bs-toggle="modal" data-bs-target="#productOptionsModal-<?= esc($product['id']) ?>">
                                Lihat detail produk
                            </button>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
            <div id="noShopResults" class="col-12 d-none">
                <div class="text-center rounded-4 border bg-white py-5 px-3">
                    <h2 class="h5 fw-bold">Produk tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Coba kata kunci atau filter harga yang berbeda.</p>
                </div>
            </div>

            <?php foreach ($products as $product): ?>
                <?php $productImageList = $product['images'] ?? []; ?>
                <?php $baseSalePrice = round((float) $product['price'] * (100 - (float) ($product['discount_percent'] ?? 0)) / 100, 2); ?>
                <div class="modal fade product-options-modal" id="productOptionsModal-<?= esc($product['id']) ?>" tabindex="-1" aria-labelledby="productOptionsTitle-<?= esc($product['id']) ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title fs-5 fw-semibold" id="productOptionsTitle-<?= esc($product['id']) ?>">Detail produk</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <form action="<?= base_url('customer/cart/add') ?>" method="post" data-variant-stocks="<?= esc(json_encode($product['variant_stocks'] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>" data-variant-prices="<?= esc(json_encode($product['variant_prices'] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>" data-base-price="<?= esc($product['price'], 'attr') ?>" data-discount-percent="<?= esc($product['discount_percent'] ?? 0, 'attr') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
                                <div class="modal-body">
                                    <div class="row g-4 align-items-start">
                                        <div class="col-md-5">
                                            <?php if ($productImageList): ?>
                                                <div id="productGallery-<?= esc($product['id']) ?>" class="carousel slide" data-bs-touch="true">
                                                    <?php if (count($productImageList) > 1): ?>
                                                        <div class="carousel-indicators">
                                                            <?php foreach ($productImageList as $imageIndex => $imageName): ?>
                                                                <button type="button" data-bs-target="#productGallery-<?= esc($product['id']) ?>" data-bs-slide-to="<?= esc($imageIndex) ?>" class="<?= $imageIndex === 0 ? 'active' : '' ?>" <?= $imageIndex === 0 ? 'aria-current="true"' : '' ?> aria-label="Gambar <?= esc($imageIndex + 1) ?>"></button>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="carousel-inner rounded-3">
                                                        <?php foreach ($productImageList as $imageIndex => $imageName): ?>
                                                            <div class="carousel-item <?= $imageIndex === 0 ? 'active' : '' ?>">
                                                                <img src="<?= base_url('uploads/products/' . rawurlencode($imageName)) ?>" class="d-block w-100 rounded-3" alt="<?= esc($product['name']) ?> - gambar <?= esc($imageIndex + 1) ?>" style="height:300px;object-fit:contain;background:#f4f4f5">
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php if (count($productImageList) > 1): ?>
                                                        <button class="carousel-control-prev" type="button" data-bs-target="#productGallery-<?= esc($product['id']) ?>" data-bs-slide="prev" aria-label="Gambar sebelumnya">
                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        </button>
                                                        <button class="carousel-control-next" type="button" data-bs-target="#productGallery-<?= esc($product['id']) ?>" data-bs-slide="next" aria-label="Gambar berikutnya">
                                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="product-img d-flex align-items-center justify-content-center text-secondary rounded-3">Belum ada foto</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-7">
                                            <h3 class="h5 fw-semibold"><?= esc($product['name']) ?></h3>
                                            <p class="price fs-5 mb-1" data-current-price>
                                                <span data-sale-price>Rp <?= number_format($baseSalePrice, 0, ',', '.') ?></span>
                                                <del data-regular-price class="small text-secondary ms-1" <?= $baseSalePrice >= (float) $product['price'] ? 'hidden' : '' ?>>Rp <?= number_format($product['price'], 0, ',', '.') ?></del>
                                                <?php if ((float) ($product['discount_percent'] ?? 0) > 0): ?><span class="badge text-bg-danger ms-1" data-current-discount><?= rtrim(rtrim(number_format((float) $product['discount_percent'], 2, ',', '.'), '0'), ',') ?>% OFF</span><?php else: ?><span class="badge text-bg-danger ms-1" data-current-discount hidden></span><?php endif; ?>
                                            </p>
                                            <p class="text-secondary small mb-4">Stok tersedia: <strong data-selected-stock><?= esc($product['stock']) ?></strong></p>
                                            <section class="border rounded-3 bg-light p-3 mb-4">
                                                <h4 class="h6 fw-semibold mb-3">Keterangan Produk</h4>
                                                <dl class="row small mb-0">
                                                    <dt class="col-4 text-secondary">Kategori</dt>
                                                    <dd class="col-8"><?= esc($product['category_name'] ?? 'Belum ditentukan') ?></dd>
                                                    <dt class="col-4 text-secondary">Ukuran</dt>
                                                    <dd class="col-8"><?= esc($product['size'] ?: 'Belum ditentukan') ?></dd>
                                                    <dt class="col-4 text-secondary">Warna</dt>
                                                    <dd class="col-8 mb-0"><?= esc($product['color'] ?: 'Belum ditentukan') ?></dd>
                                                </dl>
                                                <hr>
                                                <h5 class="small fw-semibold">Deskripsi</h5>
                                                <p class="product-description text-secondary small mb-0"><?= trim((string) ($product['description'] ?? '')) !== '' ? esc($product['description']) : 'Deskripsi produk belum tersedia.' ?></p>
                                            </section>

                                            <?php if (!empty($product['color_options'])): ?>
                                                <fieldset class="mb-4">
                                                    <legend class="form-label fw-semibold">Warna</legend>
                                                    <div class="variant-options">
                                                        <?php foreach ($product['color_options'] as $optionIndex => $color): ?>
                                                            <?php $colorInputId = 'color-' . $product['id'] . '-' . $optionIndex; ?>
                                                            <input class="btn-check" type="radio" name="color" id="<?= esc($colorInputId) ?>" value="<?= esc($color) ?>" autocomplete="off" required>
                                                            <label class="variant-choice" for="<?= esc($colorInputId) ?>"><?= esc($color) ?></label>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </fieldset>
                                            <?php endif; ?>

                                            <?php if (!empty($product['size_options'])): ?>
                                                <fieldset class="mb-4">
                                                    <legend class="form-label fw-semibold">Ukuran</legend>
                                                    <div class="variant-options">
                                                        <?php foreach ($product['size_options'] as $optionIndex => $size): ?>
                                                            <?php $sizeInputId = 'size-' . $product['id'] . '-' . $optionIndex; ?>
                                                            <input class="btn-check" type="radio" name="size" id="<?= esc($sizeInputId) ?>" value="<?= esc($size) ?>" autocomplete="off" required>
                                                            <label class="variant-choice" for="<?= esc($sizeInputId) ?>"><?= esc($size) ?></label>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </fieldset>
                                            <?php endif; ?>

                                            <label class="form-label fw-semibold" for="quantity-<?= esc($product['id']) ?>">Jumlah</label>
                                            <input id="quantity-<?= esc($product['id']) ?>" type="number" name="quantity" min="1" max="<?= esc($product['stock']) ?>" value="1" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                                    <button class="btn btn-outline-dark" type="submit" name="intent" value="cart">Masukkan ke keranjang</button>
                                    <button class="btn btn-dark" type="submit" name="intent" value="buy_now" formaction="<?= base_url('customer/checkout/buy-now') ?>">Beli Sekarang</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5"><h5>Belum ada produk yang tersedia.</h5></div>
        <?php endif; ?>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-variant-stocks]').forEach(function (form) {
        const stockVariants = JSON.parse(form.dataset.variantStocks || '[]');
        const priceVariants = JSON.parse(form.dataset.variantPrices || '[]');
        const basePrice = Number(form.dataset.basePrice) || 0;
        const discountPercent = Number(form.dataset.discountPercent) || 0;
        const quantity = form.querySelector('input[name="quantity"]');
        const stockLabel = form.querySelector('[data-selected-stock]');
        const actionButtons = form.querySelectorAll('button[type="submit"]');
        const salePriceLabel = form.querySelector('[data-sale-price]');
        const regularPriceLabel = form.querySelector('[data-regular-price]');
        const discountLabel = form.querySelector('[data-current-discount]');
        const optionGroups = ['color', 'size'].filter(function (name) {
            return form.querySelector('input[name="' + name + '"]');
        });
        const getSelectedOptions = function () {
            const selected = { color: '', size: '' };
            let complete = true;
            optionGroups.forEach(function (name) {
                const input = form.querySelector('input[name="' + name + '"]:checked');
                if (!input) {
                    complete = false;
                } else {
                    selected[name] = input.value;
                }
            });
            return { selected: selected, complete: complete };
        };
        const formatPrice = function (price) {
            return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(price);
        };
        const updatePrice = function (selection) {
            if (!salePriceLabel || !regularPriceLabel) return;
            const variant = selection.complete ? priceVariants.find(function (item) {
                return (item.size || '') === selection.selected.size && (item.color || '') === selection.selected.color;
            }) : null;
            const regularPrice = variant ? Number(variant.price) : basePrice;
            const salePrice = Math.round(regularPrice * (100 - discountPercent)) / 100;
            salePriceLabel.textContent = formatPrice(salePrice);
            regularPriceLabel.textContent = formatPrice(regularPrice);
            regularPriceLabel.hidden = salePrice >= regularPrice;
            if (discountLabel) {
                discountLabel.hidden = discountPercent <= 0;
                discountLabel.textContent = discountPercent > 0
                    ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(discountPercent) + '% OFF'
                    : '';
            }
        };
        const updateStock = function (selection) {
            if (!stockVariants.length || !quantity || !stockLabel) return;

            if (!selection.complete) {
                stockLabel.textContent = 'Pilih ukuran dan warna';
                quantity.max = '0';
                actionButtons.forEach(function (button) { button.disabled = true; });
                return;
            }

            const variant = stockVariants.find(function (item) {
                return (item.size || '') === selection.selected.size && (item.color || '') === selection.selected.color;
            });
            const stock = variant ? Number(variant.stock) || 0 : 0;
            stockLabel.textContent = stock > 0 ? String(stock) : 'Stok habis';
            quantity.max = String(stock);
            if (Number(quantity.value) > stock) quantity.value = stock > 0 ? String(stock) : '1';
            actionButtons.forEach(function (button) { button.disabled = stock < 1; });
        };

        form.querySelectorAll('input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                const selection = getSelectedOptions();
                updatePrice(selection);
                updateStock(selection);
            });
        });
        const initialSelection = getSelectedOptions();
        updatePrice(initialSelection);
        updateStock(initialSelection);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('productGrid');
    const searchForm = document.getElementById('shopSearchForm');
    const searchInput = document.getElementById('productSearch');
    const minPriceInput = document.getElementById('minPrice');
    const maxPriceInput = document.getElementById('maxPrice');
    const sortInput = document.getElementById('sortProducts');
    const countLabel = document.getElementById('productResultCount');
    const emptyState = document.getElementById('noShopResults');
    const cards = grid ? Array.from(grid.querySelectorAll('.shop-product')) : [];
    const categoryButtons = Array.from(document.querySelectorAll('.shop-category-button'));
    let activeCategory = 'all';
    if (!grid || !searchForm || !searchInput || !minPriceInput || !maxPriceInput || !sortInput || !countLabel) return;

    const applyShopFilters = function () {
        const query = searchInput.value.trim().toLocaleLowerCase('id');
        const minPrice = minPriceInput.value === '' ? null : Number(minPriceInput.value);
        const maxPrice = maxPriceInput.value === '' ? null : Number(maxPriceInput.value);
        let visibleCount = 0;

        cards.forEach(function (card) {
            const matchesQuery = (card.dataset.search || '').toLocaleLowerCase('id').includes(query);
            const matchesCategory = activeCategory === 'all' || card.dataset.categoryId === activeCategory;
            const price = Number(card.dataset.price);
            const matchesMin = minPrice === null || price >= minPrice;
            const matchesMax = maxPrice === null || price <= maxPrice;
            const visible = matchesQuery && matchesCategory && matchesMin && matchesMax;
            card.classList.toggle('d-none', !visible);
            if (visible) visibleCount++;
        });

        const sortedCards = cards.slice().sort(function (first, second) {
            const firstPrice = Number(first.dataset.price);
            const secondPrice = Number(second.dataset.price);
            if (sortInput.value === 'price-low') return firstPrice - secondPrice;
            if (sortInput.value === 'price-high') return secondPrice - firstPrice;
            if (sortInput.value === 'name') return (first.dataset.name || '').localeCompare(second.dataset.name || '', 'id');
            return Number(second.dataset.created) - Number(first.dataset.created)
                || Number(second.dataset.productId) - Number(first.dataset.productId);
        });
        sortedCards.forEach(function (card, index) {
            card.style.order = String(index);
        });

        countLabel.textContent = visibleCount + ' produk ditemukan';
        if (emptyState) emptyState.classList.toggle('d-none', visibleCount > 0);
    };

    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        applyShopFilters();
    });
    searchInput.addEventListener('input', applyShopFilters);
    minPriceInput.addEventListener('input', applyShopFilters);
    maxPriceInput.addEventListener('input', applyShopFilters);
    sortInput.addEventListener('change', applyShopFilters);

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.categoryId || 'all';
            categoryButtons.forEach(function (categoryButton) {
                const active = categoryButton === button;
                categoryButton.classList.toggle('active', active);
                categoryButton.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyShopFilters();
        });
    });

    const clearButton = document.getElementById('clearShopFilters');
    if (clearButton) {
        clearButton.addEventListener('click', function () {
            searchInput.value = '';
            minPriceInput.value = '';
            maxPriceInput.value = '';
            sortInput.value = 'latest';
            activeCategory = 'all';
            categoryButtons.forEach(function (button) {
                const active = button.dataset.categoryId === 'all';
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyShopFilters();
        });
    }

    applyShopFilters();
});
</script>
</body>
</html>
