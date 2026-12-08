<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --checkout-accent:var(--sp-brand); --checkout-ink:var(--sp-ink); }
        body { background:var(--sp-page); color:var(--checkout-ink); }
        .customer-navbar { background:var(--sp-surface); border-bottom:1px solid var(--sp-border); box-shadow:0 2px 12px rgba(17,24,39,.045); }
        .brand { font-size:21px; font-weight:800; letter-spacing:1.2px; color:var(--checkout-accent); }
        .customer-nav-link { color:#555!important; font-weight:600; padding:.5rem .8rem!important; }
        .customer-nav-link:hover, .customer-nav-link.active { color:var(--checkout-accent)!important; }
        .checkout-card { border:1px solid var(--sp-border); border-radius:16px; box-shadow:0 6px 22px rgba(17,24,39,.055); }
        .btn-dark { border-color:var(--checkout-accent); background:var(--checkout-accent); font-weight:700; }
        .btn-dark:hover { border-color:var(--sp-brand-dark); background:var(--sp-brand-dark); }
        .checkout-total { color:var(--checkout-accent); }
        @media (min-width:992px){ .align-lg-center{align-items:center} }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="checkout-card bg-white p-4">
                <h5 class="fw-bold mb-4">Detail Pengiriman</h5>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
                <form action="<?= base_url('customer/checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <?php if ($buyNow): ?><input type="hidden" name="buy_now" value="1"><?php endif; ?>
                    <label class="form-label fw-semibold" for="address">Alamat pengiriman dari profil</label>
                    <textarea id="address" class="form-control" rows="4" readonly><?= esc($profileAddress) ?></textarea>
                    <p class="form-text mb-3">Alamat pesanan akan otomatis menggunakan alamat profil. <a href="<?= base_url('customer/profile') ?>">Ubah alamat profil</a></p>
                    <?php if (!empty($whatsapp)): ?><p class="small mb-2">WhatsApp penerima: <strong><?= esc($whatsapp) ?></strong></p><?php endif; ?>
                    <?php if (!empty($mapUrl)): ?><p class="small mb-3">Lokasi: <a href="<?= esc($mapUrl, 'attr') ?>" target="_blank" rel="noopener">Lihat di Google Maps</a></p><?php endif; ?>
                    <label class="form-label fw-semibold" for="payment">Metode pembayaran</label>
                    <select id="payment" name="payment_method" class="form-select mb-3" data-payment-method required>
                        <option value="">Pilih tujuan pembayaran</option>
                        <optgroup label="Transfer Bank">
                            <?php foreach ($paymentMethods as $code => $method): if ($method['type'] !== 'bank') continue; ?>
                                <?php $available = $method['enabled'] && $method['account_number'] !== ''; ?>
                                <option value="<?= esc($code, 'attr') ?>" <?= $available ? '' : 'disabled' ?>>
                                    <?= esc(str_replace('Transfer Bank - ', '', $method['label'])) ?><?= $available ? '' : ($method['enabled'] ? ' (rekening belum disetel)' : ' (dinonaktifkan)') ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="E-Wallet">
                            <?php foreach ($paymentMethods as $code => $method): if ($method['type'] !== 'ewallet') continue; ?>
                                <option value="<?= esc($code, 'attr') ?>" <?= $method['enabled'] && $method['account_number'] !== '' ? '' : 'disabled' ?>>
                                    <?= esc(str_replace('E-Wallet - ', '', $method['label'])) ?><?= $method['enabled'] && $method['account_number'] !== '' ? '' : ' (dinonaktifkan)' ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php foreach ($paymentMethods as $code => $method): if ($method['type'] === 'cod'): ?>
                            <option value="<?= esc($code, 'attr') ?>"><?= esc($method['label']) ?></option>
                        <?php endif; endforeach; ?>
                    </select>
                    <?php if (array_filter($paymentMethods, static fn ($method) => $method['type'] === 'bank' && $method['account_number'] === '') !== []): ?>
                        <p class="form-text">Transfer bank sementara belum tersedia karena nomor rekening belum dikonfigurasi.</p>
                    <?php endif; ?>
                    <?php foreach ($paymentMethods as $code => $method): if (!in_array($method['type'], ['bank', 'ewallet'], true) || !$method['enabled'] || $method['account_number'] === '') continue; ?>
                        <div class="alert alert-info d-none" data-payment-destination="<?= esc($code, 'attr') ?>">
                            Transfer ke <strong><?= esc($method['label']) ?></strong><br>
                            Nomor: <strong><?= esc($method['account_number']) ?></strong><br>
                            Atas nama: <strong><?= esc($method['account_name']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <p class="form-text mb-4">Untuk e-wallet/transfer, pesanan dibuat dahulu. Bukti pembayaran diunggah setelahnya melalui detail pesanan. COD tidak memerlukan bukti.</p>
                    <button class="btn btn-dark w-100 py-2">Buat Pesanan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="checkout-card bg-white p-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between border-bottom py-3">
                        <span><?= esc($item['name']) ?><?php if (!empty($item['selected_size'])): ?> <small class="text-secondary">Ukuran <?= esc($item['selected_size']) ?></small><?php endif; ?><?php if (!empty($item['selected_color'])): ?> <small class="text-secondary">Warna <?= esc($item['selected_color']) ?></small><?php endif; ?> × <?= esc($item['quantity']) ?></span>
                        <strong class="text-end">
                            <?php if ((float) $item['price'] < (float) $item['regular_price']): ?><del class="small text-secondary d-block">Rp <?= number_format($item['regular_price'] * $item['quantity'], 0, ',', '.') ?></del><?php endif; ?>
                            Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                        </strong>
                    </div>
                <?php endforeach; ?>
                <div class="d-flex justify-content-between pt-3">
                    <strong>Total</strong>
                    <strong class="checkout-total">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                </div>
            </div>
        </div>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
