<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'products']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'products']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div><p class="text-secondary mb-1">Inventori toko</p><h1 class="admin-page-title h2 mb-0">Produk</h1></div>
            <a class="btn btn-dark" href="<?= base_url('admin/products/create') ?>">Tambah Produk</a>
        </div>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <section class="admin-card bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0 js-data-table">
                    <thead class="table-light"><tr><th data-i18n="Produk">Produk</th><th data-i18n="Ukuran">Ukuran</th><th data-i18n="Warna">Warna</th><th data-i18n="Harga">Harga</th><th data-i18n="Stok">Stok</th><th data-i18n="Status">Status</th><th class="text-end no-sort" data-i18n="Aksi">Aksi</th></tr></thead>
                    <tbody>
                    <?php if ($products): foreach ($products as $product): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($product['name']) ?></td>
                            <td><?= esc($product['size'] ? implode(', ', array_map('trim', explode(',', $product['size']))) : '-') ?></td>
                            <td><?= esc($product['color'] ? implode(', ', array_map('trim', explode(',', $product['color']))) : '-') ?></td>
                            <td data-order="<?= esc($product['price'], 'attr') ?>">
                                <?php if ((float) ($product['discount_percent'] ?? 0) > 0): ?><del class="small text-secondary d-block">Rp <?= number_format($product['price'], 0, ',', '.') ?></del><?php endif; ?>
                                Rp <?= number_format((float) $product['price'] * (100 - (float) ($product['discount_percent'] ?? 0)) / 100, 0, ',', '.') ?>
                                <?php if ((float) ($product['discount_percent'] ?? 0) > 0): ?><span class="badge text-bg-danger"><?= esc(rtrim(rtrim(number_format((float) $product['discount_percent'], 2, ',', '.'), '0'), ',')) ?>% OFF</span><?php endif; ?>
                            </td>
                            <td data-order="<?= esc($product['stock'], 'attr') ?>"><?= esc($product['stock']) ?></td>
                            <td><span class="badge <?= $product['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= esc($product['status']) ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/products/edit/' . $product['id']) ?>">Edit</a>
                                <form class="d-inline" action="<?= base_url('admin/products/delete/' . $product['id']) ?>" method="post" data-swal-confirm="Produk ini akan dihapus permanen.">
                                    <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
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
