<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --cart-accent:var(--sp-brand); --cart-ink:var(--sp-ink); --cart-muted:var(--sp-muted); }
        body { background:var(--sp-page); color:var(--cart-ink); }
        .customer-navbar { background:var(--sp-surface); border-bottom:1px solid var(--sp-border); box-shadow:0 2px 12px rgba(17,24,39,.045); }
        .brand { color:var(--cart-accent); font-size:21px; font-weight:800; letter-spacing:1.2px; }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover, .customer-nav-link.active { color:var(--cart-accent)!important; }
        .cart-heading { color:var(--cart-ink); font-size:clamp(1.7rem,3vw,2.25rem); font-weight:800; letter-spacing:-.04em; }
        .cart-item-card, .cart-summary, .cart-empty { border:1px solid var(--sp-border); border-radius:16px; background:var(--sp-surface); box-shadow:0 6px 22px rgba(17,24,39,.055); }
        .cart-item-card { padding:1.15rem; }
        .cart-item-main { display:flex; align-items:flex-start; gap:1rem; }
        .cart-product-image { width:112px; height:112px; flex:0 0 112px; object-fit:cover; border-radius:12px; background:var(--sp-page); }
        .cart-product-title { color:var(--cart-ink); font-weight:750; line-height:1.35; }
        .cart-item-price { color:var(--cart-accent); font-size:1.05rem; font-weight:800; }
        .cart-variant-chip { display:inline-flex; padding:.25rem .55rem; border:1px solid var(--sp-border); border-radius:999px; background:var(--sp-page); color:var(--cart-muted); font-size:.75rem; }
        .cart-item-footer { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-top:1rem; padding-top:1rem; border-top:1px solid var(--sp-border); }
        .quantity-control { width:142px; }
        .quantity-control .form-control { min-width:46px; }
        .quantity-step { border-color:var(--sp-border); background:var(--sp-surface); color:var(--cart-ink); }
        .quantity-step:hover { border-color:var(--cart-accent); color:var(--cart-accent); }
        .btn-cart-primary { border-color:var(--cart-accent); background:var(--cart-accent); color:#fff; font-weight:700; }
        .btn-cart-primary:hover { border-color:var(--sp-brand-dark); background:var(--sp-brand-dark); color:#fff; }
        .cart-summary { position:sticky; top:90px; padding:1.4rem; }
        .cart-summary-total { color:var(--cart-accent); font-size:1.35rem; font-weight:800; }
        .cart-empty { padding:3rem 1.5rem; text-align:center; }
        .cart-empty-icon { display:flex; width:76px; height:76px; align-items:center; justify-content:center; margin:0 auto 1.2rem; border-radius:50%; background:var(--sp-brand-soft); color:var(--cart-accent); }
        .cart-empty-icon svg { width:38px; height:38px; }
        @media (max-width:767.98px) {
            .cart-item-card { padding:.9rem; }
            .cart-product-image { width:82px; height:82px; flex-basis:82px; }
            .cart-item-footer { align-items:flex-start; flex-direction:column; }
            .cart-item-actions { width:100%; justify-content:space-between; }
            .cart-summary { position:static; }
        }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-4 py-lg-5">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <p class="text-uppercase fw-bold small mb-2" style="color:var(--cart-accent);letter-spacing:.1em">Belanja pilihanmu</p>
            <h1 class="cart-heading mb-1">Keranjang Belanja</h1>
            <p class="text-secondary mb-0">Periksa varian dan jumlah sebelum melanjutkan ke checkout.</p>
        </div>
        <a class="btn btn-outline-dark" href="<?= base_url('customer/shop') ?>">Lanjut Belanja</a>
    </header>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
        <section class="col-lg-8" aria-label="Produk di keranjang">
            <?php if ($items): ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Produk dipilih</h2>
                    <span class="text-secondary small"><?= esc($itemCount) ?> item</span>
                </div>

                <div class="d-flex flex-column gap-3">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $availableStock = (int) $item['stock'];
                        $isUnavailable = $availableStock < (int) $item['quantity'];
                        $quantityValue = max(1, min((int) $item['quantity'], max(1, $availableStock)));
                        ?>
                        <article class="cart-item-card">
                            <div class="cart-item-main">
                                <?php if (!empty($item['image'])): ?>
                                    <img class="cart-product-image" src="<?= base_url('uploads/products/' . rawurlencode($item['image'])) ?>" alt="<?= esc($item['name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="cart-product-image d-flex align-items-center justify-content-center text-secondary small">Tanpa foto</div>
                                <?php endif; ?>
                                <div class="flex-grow-1 min-w-0">
                                    <h3 class="cart-product-title h6 mb-2"><?= esc($item['name']) ?></h3>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <?php if (!empty($item['selected_size'])): ?><span class="cart-variant-chip">Ukuran <?= esc($item['selected_size']) ?></span><?php endif; ?>
                                        <?php if (!empty($item['selected_color'])): ?><span class="cart-variant-chip">Warna <?= esc($item['selected_color']) ?></span><?php endif; ?>
                                    </div>
                                    <p class="cart-item-price mb-1">
                                        Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                        <?php if ((float) $item['price'] < (float) $item['regular_price']): ?>
                                            <del class="small text-secondary ms-1">Rp <?= number_format($item['regular_price'], 0, ',', '.') ?></del>
                                            <span class="badge text-bg-danger"><?= esc(rtrim(rtrim(number_format((float) $item['discount_percent'], 2, ',', '.'), '0'), ',')) ?>% OFF</span>
                                        <?php endif; ?>
                                    </p>
                                    <small class="text-secondary">Stok varian: <?= esc($availableStock) ?></small>
                                </div>
                                <div class="d-none d-md-block text-end">
                                    <small class="text-secondary d-block mb-1">Subtotal</small>
                                    <strong>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></strong>
                                </div>
                            </div>

                            <?php if ($isUnavailable): ?>
                                <div class="alert alert-warning py-2 px-3 small mt-3 mb-0">
                                    Stok varian berubah. Perbarui jumlah sesuai stok atau hapus produk ini sebelum checkout.
                                </div>
                            <?php endif; ?>

                            <div class="cart-item-footer">
                                <form action="<?= base_url('customer/cart/update/' . $item['id']) ?>" method="post" class="d-flex align-items-center flex-wrap gap-2">
                                    <?= csrf_field() ?>
                                    <label class="visually-hidden" for="quantity-<?= esc($item['id']) ?>">Jumlah <?= esc($item['name']) ?></label>
                                    <div class="input-group quantity-control">
                                        <button class="btn quantity-step" type="button" data-quantity-step="-1" aria-label="Kurangi jumlah" <?= $availableStock < 1 ? 'disabled' : '' ?>>-</button>
                                        <input id="quantity-<?= esc($item['id']) ?>" type="number" name="quantity" min="1" max="<?= esc($availableStock) ?>" step="1" value="<?= esc($quantityValue) ?>" class="form-control text-center" required <?= $availableStock < 1 ? 'disabled' : '' ?>>
                                        <button class="btn quantity-step" type="button" data-quantity-step="1" aria-label="Tambah jumlah" <?= $availableStock < 1 ? 'disabled' : '' ?>>+</button>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary" type="submit" <?= $availableStock < 1 ? 'disabled' : '' ?>>Perbarui</button>
                                </form>

                                <div class="cart-item-actions d-flex align-items-center gap-3">
                                    <span class="d-md-none fw-semibold">Subtotal: Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></span>
                                    <form action="<?= base_url('customer/cart/remove/' . $item['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-link text-danger text-decoration-none p-0" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <section class="cart-empty">
                    <div class="cart-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.4L22 8H6"></path>
                            <circle cx="10" cy="20" r="1"></circle>
                            <circle cx="18" cy="20" r="1"></circle>
                        </svg>
                    </div>
                    <h2 class="h4 fw-bold">Keranjang masih kosong</h2>
                    <p class="text-secondary mb-4">Temukan sepatu yang kamu suka dan tambahkan ke keranjang.</p>
                    <a class="btn btn-cart-primary px-4" href="<?= base_url('customer/shop') ?>">Mulai Belanja</a>
                </section>
            <?php endif; ?>
        </section>

        <aside class="col-lg-4" aria-label="Ringkasan keranjang">
            <div class="cart-summary">
                <h2 class="h5 fw-bold mb-4">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between text-secondary mb-3">
                    <span>Total item</span>
                    <span><?= esc($itemCount) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                    <strong>Total harga</strong>
                    <strong class="cart-summary-total">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                </div>
                <?php $checkoutDisabled = !$items || $hasUnavailableItems; ?>
                <a href="<?= base_url('customer/checkout') ?>" class="btn btn-cart-primary w-100 py-2 <?= $checkoutDisabled ? 'disabled' : '' ?>" <?= $checkoutDisabled ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Lanjut ke Checkout</a>
                <?php if ($hasUnavailableItems): ?>
                    <p class="small text-danger mt-3 mb-0">Perbarui atau hapus produk yang stoknya tidak mencukupi untuk melanjutkan.</p>
                <?php endif; ?>
                <div class="text-center mt-3">
                    <a class="small text-secondary text-decoration-none" href="<?= base_url('customer/shop') ?>">Kembali melihat produk</a>
                </div>
            </div>
        </aside>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
<script>
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-quantity-step]');
    if (!button || button.disabled) return;
    const input = button.closest('.input-group').querySelector('input[name="quantity"]');
    if (!input || input.disabled) return;
    const current = Number(input.value) || 1;
    const min = Number(input.min) || 1;
    const max = Number(input.max) || current;
    input.value = String(Math.max(min, Math.min(max, current + Number(button.dataset.quantityStep))));
    input.dispatchEvent(new Event('change', { bubbles: true }));
});
</script>
</body>
</html>
