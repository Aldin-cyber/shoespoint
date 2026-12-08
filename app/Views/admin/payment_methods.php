<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Metode Pembayaran - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'payment-methods']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'payment-methods']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-secondary mb-1">Pengaturan toko</p>
            <h1 class="admin-page-title h2 mb-0">Metode Pembayaran</h1>
        </div>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <section class="admin-card bg-white p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Tambah Metode Transfer</h2>
            <form action="<?= base_url('admin/payment-methods') ?>" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="method-label">Nama metode</label>
                    <input id="method-label" name="label" class="form-control" maxlength="100" placeholder="Contoh: Transfer Bank - BCA" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" for="method-type">Jenis</label>
                    <select id="method-type" name="type" class="form-select" required>
                        <option value="bank">Transfer bank</option>
                        <option value="ewallet">E-wallet</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="method-number">Nomor pembayaran</label>
                    <input id="method-number" name="account_number" class="form-control" maxlength="64" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" for="method-owner">Nama pemilik</label>
                    <input id="method-owner" name="account_name" class="form-control" maxlength="100" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-dark w-100">Tambah</button>
                </div>
            </form>
        </section>
        <section class="admin-card bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Metode</th><th>Nomor dan pemilik</th><th>Status</th><th class="text-end">Perbarui</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($methods as $code => $method): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($method['label']) ?></div>
                                <small class="text-secondary"><?= esc($method['type'] === 'bank' ? 'Transfer bank' : ($method['type'] === 'ewallet' ? 'E-wallet' : 'Bayar di tempat')) ?> · <?= esc($code) ?></small>
                            </td>
                            <?php if (in_array($method['type'], ['bank', 'ewallet'], true)): ?>
                                <td colspan="3">
                                    <form action="<?= base_url('admin/payment-methods/update/' . rawurlencode($code)) ?>" method="post" class="row g-2 align-items-center">
                                        <?= csrf_field() ?>
                                        <div class="col-lg-3"><input name="label" class="form-control form-control-sm" maxlength="100" value="<?= esc($method['label'], 'attr') ?>" aria-label="Nama metode" required></div>
                                        <div class="col-lg-3"><input name="account_number" class="form-control form-control-sm" maxlength="64" value="<?= esc($method['account_number'], 'attr') ?>" placeholder="Nomor pembayaran" aria-label="Nomor pembayaran"></div>
                                        <div class="col-lg-2"><input name="account_name" class="form-control form-control-sm" maxlength="100" value="<?= esc($method['account_name'], 'attr') ?>" placeholder="Nama pemilik" aria-label="Nama pemilik"></div>
                                        <div class="col-lg-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="enabled" value="1" id="enabled-<?= esc($code, 'attr') ?>" <?= $method['enabled'] ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="enabled-<?= esc($code, 'attr') ?>">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-2"><button class="btn btn-sm btn-outline-dark w-100">Simpan</button></div>
                                    </form>
                                </td>
                            <?php else: ?>
                                <td><?= esc($method['account_number'] ?: 'Tidak diperlukan') ?></td>
                                <td><span class="badge text-bg-success">Aktif</span></td>
                                <td class="text-end">—</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
