<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'users']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'users']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-secondary mb-1" data-i18n="Kelola akses toko">Kelola akses toko</p>
            <h1 class="admin-page-title h2 mb-0" data-i18n="Pengguna">Pengguna</h1>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <section class="admin-card bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0 js-data-table">
                    <thead class="table-light">
                        <tr><th data-i18n="Nama">Nama</th><th>Email</th><th data-i18n="Peran">Peran</th><th data-i18n="Terdaftar">Terdaftar</th><th class="no-sort" data-i18n="Ubah peran">Ubah peran</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($user['name']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td><span class="badge text-bg-light"><?= esc($user['role']) ?></span></td>
                            <td data-order="<?= esc(strtotime($user['created_at']), 'attr') ?>"><?= esc(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                            <td>
                                <?php if ((int) $user['id'] === (int) session()->get('user_id')): ?>
                                    <span class="text-secondary small">Akun yang sedang digunakan</span>
                                <?php else: ?>
                                    <form action="<?= base_url('admin/users/role/' . $user['id']) ?>" method="post" class="d-flex gap-2">
                                        <?= csrf_field() ?>
                                        <select name="role" class="form-select form-select-sm" aria-label="Peran untuk <?= esc($user['name']) ?>">
                                            <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <button class="btn btn-sm btn-outline-dark" type="submit" data-i18n="Simpan">Simpan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <p class="text-secondary small mt-3">Admin tidak dapat mengubah peran akunnya sendiri. Sistem juga selalu mempertahankan setidaknya satu admin.</p>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
