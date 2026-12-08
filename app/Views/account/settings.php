<!DOCTYPE html>
<html lang="<?= esc($preferences['language']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="<?= $isAdmin ? 'admin-body' : '' ?>">
<?php if ($isAdmin): ?>
    <?= view('layouts/admin_sidebar', ['activeMenu' => 'settings']) ?>
    <div class="admin-main">
        <?= view('layouts/admin_header', ['activeMenu' => 'settings']) ?>
<?php else: ?>
    <?= view('layouts/customer_navbar') ?>
<?php endif; ?>
<main class="container py-4">
    <div class="mb-4">
        <p class="text-secondary mb-1" data-i18n="Preferensi akun">Preferensi akun</p>
        <h1 class="h3 fw-semibold mb-0" data-i18n="Pengaturan">Pengaturan</h1>
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('settings_errors')): ?>
        <div class="alert alert-danger" data-swal="error">
            <?php foreach (session()->getFlashdata('settings_errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <section class="admin-card bg-white p-4">
        <form action="<?= base_url($isAdmin ? 'admin/settings' : 'customer/settings') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="theme" data-i18n="Tema">Tema</label>
                <select id="theme" name="theme" class="form-select">
                    <option value="light" <?= $preferences['theme'] === 'light' ? 'selected' : '' ?> data-i18n="Terang">Terang</option>
                    <option value="dark" <?= $preferences['theme'] === 'dark' ? 'selected' : '' ?> data-i18n="Gelap">Gelap</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold" for="language" data-i18n="Bahasa">Bahasa</label>
                <select id="language" name="language" class="form-select">
                    <option value="id" <?= $preferences['language'] === 'id' ? 'selected' : '' ?>>Bahasa Indonesia</option>
                    <option value="en" <?= $preferences['language'] === 'en' ? 'selected' : '' ?>>English</option>
                </select>
            </div>
            <button type="submit" class="btn btn-dark" data-i18n="Simpan pengaturan">Simpan pengaturan</button>
        </form>
    </section>
</main>
<?php if ($isAdmin): ?></div><?php endif; ?>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
