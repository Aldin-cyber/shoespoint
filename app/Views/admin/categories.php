<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kategori - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'categories']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'categories']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4"><p class="text-secondary mb-1">Pengaturan katalog</p><h1 class="admin-page-title h2 mb-0">Kategori</h1></div>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-4">
                <section class="admin-card bg-white p-4">
                    <h2 class="h5 fw-bold mb-3">Tambah Kategori</h2>
                    <form action="<?= base_url('admin/categories') ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="name" class="form-label fw-semibold">Nama kategori</label>
                        <input id="name" name="name" class="form-control mb-3" placeholder="Contoh: Sneakers" required>
                        <button class="btn btn-dark w-100">Simpan Kategori</button>
                    </form>
                </section>
            </div>
            <div class="col-lg-8">
                <section class="admin-card bg-white">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 js-data-table">
                            <thead class="table-light"><tr><th data-i18n="Nama Kategori">Nama Kategori</th><th class="text-end no-sort" data-i18n="Aksi">Aksi</th></tr></thead>
                            <tbody>
                            <?php if ($categories): foreach ($categories as $category): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($category['name']) ?></td>
                                    <td class="text-end">
                                        <form action="<?= base_url('admin/categories/delete/' . $category['id']) ?>" method="post" data-swal-confirm="Kategori ini akan dihapus.">
                                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
