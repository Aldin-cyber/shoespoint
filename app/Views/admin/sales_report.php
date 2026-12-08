<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
    <style>
        @media print {
            @page { margin: 14mm; }
            body.admin-body { background:#fff!important; color:#000!important; }
            .admin-sidebar, .admin-mobilebar, .admin-topbar, .sales-report-filter,
            .sales-report-print-button, .alert { display:none!important; }
            .admin-main { margin:0!important; }
            .sales-report-main { padding:0!important; }
            .admin-card { border-color:#ccc!important; box-shadow:none!important; }
            .table-responsive { overflow:visible!important; }
            .table { font-size:10pt; }
            .table th, .table td { padding:.4rem!important; color:#000!important; }
            .table thead { display:table-header-group; }
            .table tr { break-inside:avoid; }
            .badge { border:1px solid #ccc!important; background:#fff!important; color:#000!important; }
        }
    </style>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'sales-report']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'sales-report']) ?>
    <main class="container-fluid p-4 p-lg-5 sales-report-main">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-secondary mb-1">Analisis transaksi</p>
                <h1 class="admin-page-title h2 mb-0">Laporan Penjualan</h1>
            </div>
            <button type="button" class="btn btn-outline-dark sales-report-print-button" data-print-report data-i18n="Cetak laporan">Cetak laporan</button>
        </div>

        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

        <section class="admin-card bg-white p-4 mb-4 sales-report-filter">
            <form action="<?= base_url('admin/reports/sales') ?>" method="get" class="row g-3 align-items-end">
                <div class="col-md-4 col-lg-3">
                    <label for="period" class="form-label">Periode laporan</label>
                    <select id="period" name="period" class="form-select">
                        <option value="weekly" <?= $period === 'weekly' ? 'selected' : '' ?>>Mingguan</option>
                        <option value="monthly" <?= $period === 'monthly' ? 'selected' : '' ?>>Bulanan</option>
                    </select>
                </div>
                <div class="col-md-4 col-lg-3">
                    <label for="date" class="form-label">Tanggal acuan</label>
                    <input id="date" type="date" name="date" class="form-control" value="<?= esc($date, 'attr') ?>" required>
                </div>
                <div class="col-md-4 col-lg-6 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-dark">Tampilkan</button>
                    <button type="submit" class="btn btn-outline-dark" formaction="<?= base_url('admin/reports/sales/download') ?>">Unduh CSV</button>
                </div>
            </form>
        </section>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 fw-semibold mb-0">Ringkasan <?= esc($periodLabel) ?></h2>
            <span class="badge text-bg-light">
                <?= esc($startDate->format('d/m/Y')) ?> – <?= esc($endDate->format('d/m/Y')) ?>
            </span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <section class="admin-card bg-white p-4 h-100">
                    <div class="text-secondary">Total omzet</div>
                    <div class="h3 fw-semibold mt-2 mb-0">Rp <?= number_format($revenue, 0, ',', '.') ?></div>
                </section>
            </div>
            <div class="col-sm-6">
                <section class="admin-card bg-white p-4 h-100">
                    <div class="text-secondary">Jumlah pesanan</div>
                    <div class="h3 fw-semibold mt-2 mb-0"><?= number_format($orderCount, 0, ',', '.') ?></div>
                </section>
            </div>
        </div>

        <section class="admin-card bg-white">
            <div class="p-4 border-bottom">
                <h2 class="h5 fw-semibold mb-1">Transaksi</h2>
                <p class="text-secondary small mb-0">Pesanan yang dibatalkan tidak dihitung dalam laporan.</p>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                    <tr><th>Tanggal</th><th>Invoice</th><th>Customer</th><th>Status</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                    <?php if ($orders): foreach ($orders as $order): ?>
                        <tr>
                            <td><?= esc(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                            <td class="fw-semibold"><?= esc($order['invoice']) ?></td>
                            <td><?= esc($order['customer_name']) ?><br><small class="text-secondary"><?= esc($order['email']) ?></small></td>
                            <td><span class="badge text-bg-light"><?= esc($order['status']) ?></span></td>
                            <td class="text-end" data-order="<?= esc($order['total'], 'attr') ?>">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada transaksi pada periode ini.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
