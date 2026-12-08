<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f6f6f3; color:#171717; }
        .customer-navbar { background:#fff; border-bottom:1px solid #e8e8e4; }
        .brand { font-size:21px; font-weight:800; letter-spacing:1.5px; color:#171717; }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover { color:#171717!important; }
        .metric-card { border:1px solid #ecece8; border-radius:14px; }
        .status-pill { background:#efefeb; border-radius:999px; font-size:.75rem; padding:.35rem .65rem; }
        @media (min-width:992px){ .align-lg-center{align-items:center} }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
        <div>
            <p class="text-secondary mb-1">Area pelanggan</p>
            <h2 class="fw-bold mb-0">Halo, <?= esc(session()->get('name')) ?>!</h2>
        </div>
        <a class="btn btn-dark mt-3 mt-md-0" href="<?= base_url('customer/shop') ?>">Mulai Belanja</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="metric-card bg-white p-4 h-100">
                <p class="text-secondary mb-1">Produk di keranjang</p>
                <h3 class="fw-bold mb-0"><?= esc($cartCount) ?></h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="metric-card bg-white p-4 h-100">
                <p class="text-secondary mb-1">Pesanan terbaru</p>
                <h3 class="fw-bold mb-0"><?= count($orders) ?></h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold py-3">Pesanan Terbaru</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 js-data-table">
                <thead class="table-light"><tr><th data-i18n="Invoice">Invoice</th><th data-i18n="Total">Total</th><th data-i18n="Status">Status</th><th class="no-sort"></th></tr></thead>
                <tbody>
                <?php if ($orders): foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['invoice']) ?></td>
                        <td data-order="<?= esc($order['total'], 'attr') ?>">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        <td><span class="status-pill"><?= esc($order['status']) ?></span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="<?= base_url('customer/orders/' . $order['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
