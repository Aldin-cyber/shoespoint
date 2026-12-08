<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
    <style>
        body { background:#f6f6f3; }
        .customer-navbar { background:#fff; border-bottom:1px solid #e8e8e4; }
        .brand { font-size:21px; font-weight:800; letter-spacing:1.5px; color:#171717; }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover { color:#171717!important; }
        @media (min-width:992px){ .align-lg-center{align-items:center} }
    </style>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-5">
    <h2 class="fw-bold mb-4">Riwayat Pesanan</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php
    $paymentStatusLabels = [
        'not_required' => 'Tidak perlu (COD)',
        'awaiting_proof' => 'Menunggu bukti pembayaran',
        'awaiting_confirmation' => 'Menunggu konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'rejected' => 'Bukti ditolak',
    ];
    ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 js-data-table">
                <thead class="table-light"><tr><th data-i18n="Invoice">Invoice</th><th data-i18n="Tanggal">Tanggal</th><th data-i18n="Total">Total</th><th data-i18n="Status">Status</th><th>Status Pembayaran</th><th class="no-sort"></th></tr></thead>
                <tbody>
                <?php if ($orders): foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($order['invoice']) ?></td>
                        <td data-order="<?= esc(strtotime($order['created_at']), 'attr') ?>"><?= esc(substr($order['created_at'], 0, 10)) ?></td>
                        <td data-order="<?= esc($order['total'], 'attr') ?>">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        <td><span class="badge text-bg-dark"><?= esc($order['status']) ?></span></td>
                        <td><?= esc($paymentStatusLabels[$order['payment_status']] ?? $order['payment_status']) ?></td>
                        <td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('customer/orders/' . $order['id']) ?>">Detail</a></td>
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
