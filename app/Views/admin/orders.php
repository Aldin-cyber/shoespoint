<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pesanan - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'orders']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'orders']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4"><p class="text-secondary mb-1">Transaksi toko</p><h1 class="admin-page-title h2 mb-0">Pesanan</h1></div>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <?php
        $paymentStatusLabels = [
            'not_required' => 'Tidak perlu (COD)',
            'awaiting_proof' => 'Menunggu bukti pembayaran',
            'awaiting_confirmation' => 'Menunggu konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'rejected' => 'Ditolak',
        ];
        ?>
        <section class="admin-card bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0 js-data-table">
                    <thead class="table-light"><tr><th data-i18n="Invoice">Invoice</th><th data-i18n="Customer">Customer</th><th>Alamat &amp; Kontak</th><th data-i18n="Total">Total</th><th>Pembayaran</th><th>Status Pembayaran</th><th data-i18n="Status">Status</th><th class="no-sort">Verifikasi Bukti</th><th class="no-sort" data-i18n="Perbarui Status">Perbarui Status</th></tr></thead>
                    <tbody>
                    <?php if ($orders): foreach ($orders as $order): ?>
                        <?php $paymentMethod = $paymentMethods[$order['payment_method']] ?? null; ?>
                        <?php $requiresPaymentConfirmation = $paymentMethod !== null && in_array($paymentMethod['type'], ['bank', 'ewallet'], true); ?>
                        <tr>
                            <td class="fw-bold"><?= esc($order['invoice']) ?></td>
                            <td><?= esc($order['customer_name']) ?><br><small class="text-secondary"><?= esc($order['email']) ?></small></td>
                            <td>
                                <span><?= esc($order['address']) ?></span><br>
                                <?php if (!empty($order['whatsapp'])): ?>
                                    <?php $whatsappLink = preg_replace('/\D+/', '', (string) $order['whatsapp']); ?>
                                    <?php if (str_starts_with($whatsappLink, '0')): ?><?php $whatsappLink = '62' . substr($whatsappLink, 1); ?><?php endif; ?>
                                    <a class="small" href="https://wa.me/<?= esc($whatsappLink, 'attr') ?>" target="_blank" rel="noopener">WhatsApp: <?= esc($order['whatsapp']) ?></a><br>
                                <?php endif; ?>
                                <?php if (!empty($order['map_url'])): ?><a class="small" href="<?= esc($order['map_url'], 'attr') ?>" target="_blank" rel="noopener">Lihat lokasi</a><?php endif; ?>
                            </td>
                            <td data-order="<?= esc($order['total'], 'attr') ?>">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                            <td><?= esc($paymentMethod['label'] ?? $order['payment_method']) ?></td>
                            <td>
                                <span class="badge text-bg-light"><?= esc($paymentStatusLabels[$order['payment_status']] ?? $order['payment_status']) ?></span>
                            </td>
                            <td><span class="badge text-bg-light"><?= esc($order['status']) ?></span></td>
                            <td>
                                <?php if (!empty($order['payment_proof'])): ?>
                                    <a class="btn btn-sm btn-outline-dark mb-1" href="<?= base_url('admin/orders/payment-proof/' . $order['id']) ?>" target="_blank" rel="noopener">Lihat bukti</a>
                                <?php endif; ?>
                                <?php if ($order['payment_status'] === 'awaiting_confirmation' && $order['status'] !== 'cancelled'): ?>
                                    <form action="<?= base_url('admin/orders/payment/' . $order['id']) ?>" method="post" class="d-flex flex-wrap gap-1">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-success" name="decision" value="confirm">Konfirmasi</button>
                                        <button class="btn btn-sm btn-outline-danger" name="decision" value="reject">Tolak</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?= base_url('admin/orders/status/' . $order['id']) ?>" method="post" class="d-flex gap-2">
                                    <?= csrf_field() ?>
                                    <select name="status" class="form-select form-select-sm" style="max-width:150px">
                                        <?php foreach (['pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label): ?>
                                            <?php $blockedByPayment = $requiresPaymentConfirmation && $order['payment_status'] !== 'confirmed' && in_array($value, ['processing', 'shipped', 'completed'], true); ?>
                                            <option value="<?= esc($value) ?>" <?= $order['status'] === $value ? 'selected' : '' ?> <?= $blockedByPayment ? 'disabled' : '' ?>><?= esc($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-dark">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
