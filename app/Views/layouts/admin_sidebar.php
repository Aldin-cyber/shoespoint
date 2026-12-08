<style>
    body.admin-body { min-height:100vh; margin:0; background:#f5f5f2; color:#171717; }
    .admin-sidebar {
        --bs-offcanvas-width:260px;
        background:#171717;
        color:#fff;
        border:0;
    }
    .admin-sidebar .offcanvas-header { padding:28px 24px 20px; }
    .admin-brand { color:#fff; font-size:20px; font-weight:800; letter-spacing:1.5px; text-decoration:none; }
    .admin-sidebar .offcanvas-body { display:flex; flex-direction:column; padding:8px 16px 20px; }
    .admin-user { margin:8px 8px 24px; padding:14px; border:1px solid #383838; border-radius:12px; }
    .admin-user-name { font-weight:700; }
    .admin-user-role { color:#aaa; font-size:.8rem; }
    .admin-nav-label { margin:0 12px 8px; color:#8d8d8d; font-size:.7rem; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; }
    .admin-link { display:block; margin-bottom:5px; padding:11px 12px; border-radius:9px; color:#c8c8c8; font-weight:600; text-decoration:none; }
    .admin-link:hover, .admin-link.active { background:#303030; color:#fff; }
    .admin-sidebar-footer { margin-top:auto; padding:16px 8px 0; }
    .admin-mobilebar { position:sticky; top:0; z-index:1020; background:#171717; }
    .admin-mobilebar .navbar-brand { color:#fff; font-weight:800; letter-spacing:1px; }
    .admin-main { min-height:100vh; }
    .admin-page-title { font-weight:800; letter-spacing:-.5px; }
    .admin-card { border:1px solid #ecece8; border-radius:14px; }
    @media (min-width:768px) {
        .admin-sidebar.offcanvas {
            position:fixed;
            top:0;
            bottom:0;
            left:0;
            width:260px;
            visibility:visible!important;
            transform:none!important;
        }
        .admin-sidebar .offcanvas-header .btn-close { display:none; }
        .admin-main { margin-left:260px; }
        .admin-mobilebar { display:none; }
    }
</style>

<nav class="navbar admin-mobilebar d-md-none">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="<?= base_url('admin/dashboard') ?>">SHOESPOINT ADMIN</a>
        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
            Menu
        </button>
    </div>
</nav>

<aside class="offcanvas offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header">
        <a id="adminSidebarLabel" class="admin-brand" href="<?= base_url('admin/dashboard') ?>">SHOESPOINT</a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body">
        <div class="admin-user">
            <div class="admin-user-name"><?= esc(session()->get('name')) ?></div>
            <div class="admin-user-role" data-i18n="Administrator">Administrator</div>
        </div>
        <div class="admin-nav-label" data-i18n="Menu utama">Menu utama</div>
        <a class="admin-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>" data-i18n="Dashboard">Dashboard</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'products' ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>" data-i18n="Produk">Produk</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'categories' ? 'active' : '' ?>" href="<?= base_url('admin/categories') ?>" data-i18n="Kategori">Kategori</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'payment-methods' ? 'active' : '' ?>" href="<?= base_url('admin/payment-methods') ?>">Metode Pembayaran</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'orders' ? 'active' : '' ?>" href="<?= base_url('admin/orders') ?>" data-i18n="Pesanan">Pesanan</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'sales-report' ? 'active' : '' ?>" href="<?= base_url('admin/reports/sales') ?>" data-i18n="Laporan Penjualan">Laporan Penjualan</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>" data-i18n="Pengguna">Pengguna</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'calendar' ? 'active' : '' ?>" href="<?= base_url('admin/calendar') ?>" data-i18n="Kalender">Kalender</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'inbox' ? 'active' : '' ?>" href="<?= base_url('admin/inbox') ?>" data-i18n="Inbox">Inbox</a>
        <a class="admin-link <?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>" data-i18n="Pengaturan">Pengaturan</a>
        <div class="admin-sidebar-footer">
            <a class="admin-link" href="<?= base_url('/') ?>" data-i18n="Lihat Website">Lihat Website</a>
            <a class="admin-link text-danger" href="<?= base_url('logout') ?>" data-i18n="Keluar">Keluar</a>
        </div>
    </div>
</aside>
