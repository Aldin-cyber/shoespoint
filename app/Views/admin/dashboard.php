<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'dashboard']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'dashboard']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-secondary mb-1" data-i18n="Ringkasan toko">Ringkasan toko</p>
            <h1 class="admin-page-title h2 mb-0">Dashboard</h1>
        </div>
        <div class="row g-3">
            <?php foreach ([
                ['Produk', $productCount],
                ['Kategori', $categoryCount],
                ['Pesanan', $orderCount],
                ['Customer', $customerCount],
                ['Omzet', 'Rp ' . number_format($revenueTotal, 0, ',', '.')],
                ['Pesanan bulan ini', $monthOrderCount],
            ] as [$label, $count]): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="admin-card bg-white p-4 h-100">
                        <div class="text-secondary"><?= esc($label) ?></div>
                        <div class="h2 fw-semibold mt-2 mb-0"><?= esc($count) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <section class="admin-card bg-white mt-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-semibold mb-1" data-i18n="Penjualan 7 hari terakhir">Penjualan 7 hari terakhir</h2>
                    <p class="text-secondary small mb-0" data-i18n="Omzet pesanan selain yang dibatalkan.">Omzet pesanan selain yang dibatalkan.</p>
                </div>
                <span class="badge text-bg-light" data-i18n="7 hari">7 hari</span>
            </div>
            <div class="sales-chart-wrap">
                <canvas id="salesChart" role="img" aria-label="Grafik omzet dan jumlah pesanan tujuh hari terakhir"
                    data-sales-chart="<?= esc(json_encode($salesChart, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>"></canvas>
            </div>
        </section>

        <div class="row g-4 mt-1">
            <div class="col-xl-7">
                <section class="admin-card bg-white h-100">
                    <div class="p-4 border-bottom"><h2 class="h5 fw-semibold mb-0" data-i18n="Pesanan terbaru">Pesanan terbaru</h2></div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 js-data-table">
                            <thead class="table-light"><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($order['invoice']) ?></td>
                                    <td><?= esc($order['customer_name']) ?></td>
                                    <td data-order="<?= esc($order['total'], 'attr') ?>">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                    <td><span class="badge text-bg-light"><?= esc($order['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <div class="col-xl-5">
                <section class="admin-card bg-white h-100">
                    <div class="p-4 border-bottom"><h2 class="h5 fw-semibold mb-0" data-i18n="Produk terlaris">Produk terlaris</h2></div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light"><tr><th>Produk</th><th>Terjual</th><th>Omzet</th></tr></thead>
                            <tbody>
                            <?php foreach ($topProducts as $product): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($product['name']) ?></td>
                                    <td data-order="<?= esc($product['units_sold'], 'attr') ?>"><?= esc($product['units_sold']) ?></td>
                                    <td data-order="<?= esc($product['revenue'], 'attr') ?>">Rp <?= number_format($product['revenue'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
