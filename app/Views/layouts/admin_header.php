<?php
$pageLabels = [
    'dashboard' => 'Dashboard',
    'products' => 'Produk',
    'categories' => 'Kategori',
    'payment-methods' => 'Metode Pembayaran',
    'orders' => 'Pesanan',
    'sales-report' => 'Laporan Penjualan',
    'users' => 'Pengguna',
    'calendar' => 'Kalender',
    'inbox' => 'Inbox',
    'settings' => 'Pengaturan',
];
$pageLabel = $pageLabels[$activeMenu ?? ''] ?? 'Dashboard';
?>
<header class="admin-topbar">
    <div class="admin-topbar-path"><span data-i18n="Admin">Admin</span> <span class="mx-2">/</span><strong class="text-dark" data-i18n="<?= esc($pageLabel) ?>"><?= esc($pageLabel) ?></strong></div>
    <div class="d-flex align-items-center gap-3">
        <?= view('layouts/ui_preferences') ?>
        <div class="admin-topbar-user"><?= esc(session()->get('name')) ?></div>
    </div>
</header>
