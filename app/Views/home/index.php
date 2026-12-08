<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SHOESPOINT - Toko Sepatu Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; background:var(--sp-page); color:var(--sp-ink); font-family:Inter,"Segoe UI",Arial,sans-serif; }
        .site-navbar { background:rgba(255,255,255,.96); border-bottom:1px solid var(--sp-border); }
        .brand { font-size:1.25rem; font-weight:850; letter-spacing:.12em; }
        .home-nav-link { color:#334155; font-weight:650; }
        .home-nav-link:hover { color:var(--sp-brand); }
        .home-search { width:min(100%,280px); }
        .hero { min-height:430px; display:flex; align-items:center; margin-top:32px; padding:clamp(32px,7vw,76px); }
        .hero-copy { max-width:700px; }
        .hero h1 { margin-bottom:22px; font-size:clamp(46px,8vw,88px); line-height:.95; letter-spacing:-4px; }
        .hero p { max-width:520px; font-size:18px; line-height:1.7; }
        .hero-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
        .hero-actions .btn { padding:12px 22px; font-weight:700; }
        .category-pill { border:1px solid var(--sp-border); border-radius:999px; background:var(--sp-surface); color:var(--sp-ink); font-weight:700; padding:.7rem 1.15rem; }
        .category-pill:hover,.category-pill.active { border-color:var(--sp-brand); background:var(--sp-brand-soft); color:var(--sp-brand); }
        .home-product-card { overflow:hidden; border:1px solid var(--sp-border); border-radius:16px; background:var(--sp-surface); transition:transform .2s ease, box-shadow .2s ease; }
        .home-product-card:hover { transform:translateY(-4px); box-shadow:0 14px 28px rgba(109,40,217,.12); }
        .home-product-image { display:flex; width:100%; height:210px; align-items:center; justify-content:center; object-fit:contain; background:#fff; }
        .home-product-name { min-height:2.7em; color:var(--sp-ink); font-weight:700; }
        .home-footer { margin-top:4rem; }
        @media(max-width:575.98px) { .hero { min-height:380px; margin-top:18px; } .hero h1 { letter-spacing:-2px; } .home-search { width:100%; } .home-product-image { height:170px; } }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand text-dark" href="<?= base_url('/') ?>">SHOESPOINT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-lg-4 me-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link home-nav-link" href="#kategori">Kategori</a></li>
                <li class="nav-item"><a class="nav-link home-nav-link" href="#katalog">Katalog</a></li>
            </ul>
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                <form id="homeSearchForm" class="home-search" role="search">
                    <label class="visually-hidden" for="homeSearch">Cari produk</label>
                    <input id="homeSearch" class="form-control" type="search" placeholder="Cari sepatu..." autocomplete="off">
                </form>
                <?= view('layouts/ui_preferences') ?>
                <a href="<?= base_url('login') ?>" class="btn btn-dark px-4" data-i18n="Masuk">Masuk</a>
            </div>
        </div>
    </div>
</nav>

<main class="container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success mt-3" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <section class="hero">
        <div class="hero-copy">
            <p class="text-uppercase fw-bold small mb-3" data-i18n="Temukan langkah terbaikmu">Temukan langkah terbaikmu</p>
            <h1>STEP INTO<br>YOUR STYLE.</h1>
            <p data-i18n="Temukan sepatu pilihan dengan gaya dan kenyamanan yang cocok untuk setiap langkah.">Temukan sepatu pilihan dengan gaya dan kenyamanan yang cocok untuk setiap langkah.</p>
            <div class="hero-actions">
                <a href="<?= base_url('login') ?>" class="btn btn-light" data-i18n="Masuk untuk Belanja">Masuk untuk Belanja</a>
                <a href="<?= base_url('register') ?>" class="btn btn-outline-light" data-i18n="Daftar Customer">Daftar Customer</a>
            </div>
        </div>
    </section>

    <section id="kategori" class="py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div><p class="text-uppercase small fw-bold text-info mb-1">Pilih gaya</p><h2 class="h3 fw-bold mb-0">Kategori sepatu</h2></div>
            <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold">Lihat semua</a>
        </div>
        <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori produk">
            <button type="button" class="category-pill active" data-home-category="all">Semua</button>
            <button type="button" class="category-pill" data-home-category="running">Running</button>
            <button type="button" class="category-pill" data-home-category="sneakers">Sneakers</button>
            <button type="button" class="category-pill" data-home-category="casual">Casual</button>
            <button type="button" class="category-pill" data-home-category="sport">Sport</button>
        </div>
    </section>

    <section id="katalog" class="pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div><p class="text-uppercase small fw-bold text-info mb-1">Koleksi pilihan</p><h2 class="h3 fw-bold mb-0">Katalog sepatu</h2></div>
            <span id="homeProductCount" class="text-secondary"><?= count($products) ?> produk tersedia</span>
        </div>
        <div id="homeProductGrid" class="row g-3 g-lg-4">
            <?php foreach ($products as $product): ?>
                <?php
                $searchText = strtolower(implode(' ', [
                    $product['name'],
                    $product['description'] ?? '',
                    $product['category_name'] ?? '',
                ]));
                $discountPercent = (float) ($product['discount_percent'] ?? 0);
                ?>
                <div class="col-6 col-md-4 col-lg-3 home-product" data-search="<?= esc($searchText, 'attr') ?>" data-category="<?= esc(strtolower($product['category_name']), 'attr') ?>">
                    <article class="home-product-card h-100">
                        <?php if (!empty($product['image'])): ?>
                            <img class="home-product-image" src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>" alt="<?= esc($product['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="home-product-image text-secondary">Belum ada foto</div>
                        <?php endif; ?>
                        <div class="p-3 d-flex flex-column h-100">
                            <span class="small text-secondary mb-1"><?= esc($product['category_name']) ?></span>
                            <h3 class="home-product-name h6"><?= esc($product['name']) ?></h3>
                            <div class="mb-2">
                                <strong class="text-primary">Rp <?= number_format((float) $product['starting_price'], 0, ',', '.') ?></strong>
                                <?php if ((float) $product['starting_price'] < (float) $product['starting_regular_price']): ?>
                                    <del class="small text-secondary ms-1">Rp <?= number_format((float) $product['starting_regular_price'], 0, ',', '.') ?></del>
                                <?php endif; ?>
                                <?php if ($discountPercent > 0): ?><span class="badge text-bg-danger"><?= esc(rtrim(rtrim(number_format($discountPercent, 2, ',', '.'), '0'), ',')) ?>% OFF</span><?php endif; ?>
                            </div>
                            <small class="text-secondary mb-3">Stok tersedia: <?= esc($product['stock']) ?></small>
                            <a class="btn btn-outline-dark btn-sm mt-auto" href="<?= base_url('login') ?>">Lihat produk</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php if ($products === []): ?>
                <div class="col-12"><div class="rounded-4 border bg-white text-center p-5"><h3 class="h5 fw-bold">Produk segera hadir</h3><p class="text-secondary mb-0">Koleksi sepatu baru sedang disiapkan.</p></div></div>
            <?php else: ?>
                <div id="homeNoResults" class="col-12 d-none"><div class="rounded-4 border bg-white text-center p-5"><h3 class="h5 fw-bold">Produk tidak ditemukan</h3><p class="text-secondary mb-0">Coba kata kunci atau kategori lain.</p></div></div>
            <?php endif; ?>
        </div>
    </section>

    <section class="row g-3 pb-5">
        <div class="col-md-4"><div class="info-card"><h5 class="fw-bold" data-i18n="Pilihan berkualitas">Pilihan berkualitas</h5><p class="text-secondary mb-0">Temukan pilihan sepatu untuk kebutuhan dan gaya sehari-hari.</p></div></div>
        <div class="col-md-4"><div class="info-card"><h5 class="fw-bold" data-i18n="Belanja mudah">Belanja mudah</h5><p class="text-secondary mb-0">Masuk atau buat akun untuk memilih varian dan membuat pesanan.</p></div></div>
        <div class="col-md-4"><div class="info-card"><h5 class="fw-bold" data-i18n="Pesanan terpantau">Pesanan terpantau</h5><p class="text-secondary mb-0">Customer dapat memeriksa status dan riwayat pesanan dari akun.</p></div></div>
    </section>
</main>

<footer class="home-footer py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
        <div><strong>SHOESPOINT</strong><p class="small mb-0 mt-1">Temukan sepatu yang nyaman untuk setiap langkah.</p></div>
        <div class="small">Informasi toko: <a href="<?= base_url('login') ?>">Hubungi kami</a><br>Instagram · TikTok · Facebook</div>
        <small>© 2026 SHOESPOINT. All Rights Reserved.</small>
    </div>
</footer>
<?= view('layouts/ui_scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.getElementById('homeSearchForm');
    const searchInput = document.getElementById('homeSearch');
    const cards = Array.from(document.querySelectorAll('.home-product'));
    const categoryButtons = Array.from(document.querySelectorAll('[data-home-category]'));
    const countLabel = document.getElementById('homeProductCount');
    const noResults = document.getElementById('homeNoResults');
    let activeCategory = 'all';
    const filterProducts = function () {
        const query = searchInput.value.trim().toLocaleLowerCase('id');
        let visibleCount = 0;
        cards.forEach(function (card) {
            const category = (card.dataset.category || '').toLocaleLowerCase('id');
            const categoryMatches = activeCategory === 'all' || category.includes(activeCategory);
            const visible = categoryMatches && (card.dataset.search || '').includes(query);
            card.classList.toggle('d-none', !visible);
            if (visible) visibleCount++;
        });
        countLabel.textContent = visibleCount + ' produk tersedia';
        if (noResults) noResults.classList.toggle('d-none', visibleCount > 0);
    };

    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        filterProducts();
    });
    searchInput.addEventListener('input', filterProducts);
    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.homeCategory || 'all';
            categoryButtons.forEach(function (item) {
                const active = item === button;
                item.classList.toggle('active', active);
                item.setAttribute('aria-pressed', String(active));
            });
            filterProducts();
        });
    });
});
</script>
</body>
</html>
