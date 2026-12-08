<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f6f6f3; }
        .customer-navbar { background:#fff; border-bottom:1px solid #e8e8e4; }
        .brand { font-size:21px; font-weight:800; letter-spacing:1.5px; color:#171717; }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover { color:#171717!important; }
        .detail-card { border:1px solid #ecece8; border-radius:14px; }
        @media (min-width:992px){ .align-lg-center{align-items:center} }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-5">
    <a class="btn btn-outline-dark mb-3" href="<?= base_url('customer/orders') ?>">← Kembali</a>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <?php
    $paymentMethod = $paymentMethods[$order['payment_method']] ?? null;
    $paymentStatusLabels = [
        'not_required' => 'Tidak perlu (COD)',
        'awaiting_proof' => 'Menunggu bukti pembayaran',
        'awaiting_confirmation' => 'Menunggu konfirmasi penjual',
        'confirmed' => 'Dikonfirmasi penjual',
        'rejected' => 'Bukti ditolak',
    ];
    $whatsappLink = preg_replace('/\D+/', '', (string) ($order['whatsapp'] ?? ''));
    if (str_starts_with($whatsappLink, '0')) {
        $whatsappLink = '62' . substr($whatsappLink, 1);
    }
    ?>
    <div class="detail-card bg-white p-4">
        <div class="d-flex justify-content-between">
            <div><h3 class="fw-bold"><?= esc($order['invoice']) ?></h3><p class="text-secondary mb-0"><?= esc($order['created_at']) ?></p></div>
            <span class="badge text-bg-dark align-self-start"><?= esc($order['status']) ?></span>
        </div>
        <hr>
        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="fw-bold">Alamat pengiriman</h6>
                <?php if (!empty($order['province'])): ?>
                    <p class="mb-1">
                        <?= esc($order['village'] ?? '') ?>, <?= esc($order['district'] ?? '') ?><br>
                        <?= esc($order['city'] ?? '') ?>, <?= esc($order['province']) ?>
                    </p>
                    <p class="small text-secondary mb-0"><?= esc($order['address_description'] ?? '') ?></p>
                <?php else: ?>
                    <p class="mb-0"><?= esc($order['address']) ?></p>
                <?php endif; ?>
                <?php if ($whatsappLink !== ''): ?>
                    <p class="small mt-2 mb-0">WhatsApp: <a href="https://wa.me/<?= esc($whatsappLink, 'attr') ?>" target="_blank" rel="noopener"><?= esc($order['whatsapp']) ?></a></p>
                <?php endif; ?>
                <?php if (!empty($order['map_url'])): ?>
                    <a class="small d-inline-block mt-2" href="<?= esc($order['map_url'], 'attr') ?>" target="_blank" rel="noopener">Lihat lokasi di Google Maps</a>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold">Pembayaran</h6>
                <p class="mb-1"><?= esc($paymentMethod['label'] ?? $order['payment_method']) ?></p>
                <p class="small mb-0">Status: <?= esc($paymentStatusLabels[$order['payment_status']] ?? $order['payment_status']) ?></p>
                <?php if ($paymentMethod && in_array($paymentMethod['type'], ['bank', 'ewallet'], true) && $paymentMethod['account_number'] !== ''): ?>
                    <p class="small mt-2 mb-0">
                        Nomor tujuan: <strong><?= esc($paymentMethod['account_number']) ?></strong><br>
                        Atas nama: <strong><?= esc($paymentMethod['account_name']) ?></strong>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($order['payment_status'] === 'awaiting_confirmation'): ?>
            <div class="alert alert-info mt-4 mb-0">Bukti pembayaran Anda sedang diperiksa oleh penjual. Pesanan akan diproses setelah pembayaran dikonfirmasi.</div>
        <?php elseif (in_array($order['payment_status'], ['awaiting_proof', 'rejected'], true)): ?>
            <div class="alert <?= $order['payment_status'] === 'rejected' ? 'alert-warning' : 'alert-info' ?> mt-4">
                <?= $order['payment_status'] === 'rejected'
                    ? 'Bukti pembayaran ditolak. Silakan unggah bukti yang benar untuk diperiksa kembali.'
                    : 'Silakan lakukan pembayaran ke tujuan di atas, lalu unggah buktinya di sini.' ?>
                <form action="<?= base_url('customer/orders/' . $order['id'] . '/payment-proof') ?>" method="post" enctype="multipart/form-data" class="mt-3">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold" for="payment-proof"><?= $order['payment_status'] === 'rejected' ? 'Bukti pembayaran baru' : 'Upload bukti pembayaran' ?></label>
                    <input id="payment-proof" type="file" name="payment_proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    <div class="form-text">Format JPG, PNG, atau PDF; ukuran maksimal 5 MB.</div>
                    <button class="btn btn-dark btn-sm mt-2"><?= $order['payment_status'] === 'rejected' ? 'Kirim ulang bukti' : 'Kirim bukti pembayaran' ?></button>
                </form>
            </div>
        <?php endif; ?>
        <h6 class="fw-bold mt-4">Produk</h6>
        <?php foreach ($items as $item): ?>
            <div class="d-flex justify-content-between border-bottom py-3">
                <span><?= esc($item['name']) ?><?php if (!empty($item['size'])): ?> <small class="text-secondary">Ukuran <?= esc($item['size']) ?></small><?php endif; ?><?php if (!empty($item['color'])): ?> <small class="text-secondary">Warna <?= esc($item['color']) ?></small><?php endif; ?> × <?= esc($item['quantity']) ?></span>
                <strong>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></strong>
            </div>
        <?php endforeach; ?>
        <div class="d-flex justify-content-between pt-3"><strong>Total</strong><strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></div>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
