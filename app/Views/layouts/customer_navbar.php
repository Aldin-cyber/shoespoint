<nav class="navbar navbar-expand-lg customer-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="<?= base_url('customer/dashboard') ?>">SHOESPOINT.</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav" aria-controls="customerNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="customerNav">
            <ul class="navbar-nav ms-auto align-lg-center gap-lg-1">
                <li class="nav-item d-flex align-items-center">
                    <?= view('layouts/ui_preferences') ?>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/dashboard') ? 'active' : '' ?>" href="<?= base_url('customer/dashboard') ?>" <?= url_is('customer/dashboard') ? 'aria-current="page"' : '' ?> data-i18n="Dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/shop') ? 'active' : '' ?>" href="<?= base_url('customer/shop') ?>" <?= url_is('customer/shop') ? 'aria-current="page"' : '' ?> data-i18n="Belanja">Belanja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/cart') ? 'active' : '' ?>" href="<?= base_url('customer/cart') ?>" <?= url_is('customer/cart') ? 'aria-current="page"' : '' ?> data-i18n="Keranjang">Keranjang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/orders*') ? 'active' : '' ?>" href="<?= base_url('customer/orders') ?>" <?= url_is('customer/orders*') ? 'aria-current="page"' : '' ?> data-i18n="Pesanan">Pesanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/profile') ? 'active' : '' ?>" href="<?= base_url('customer/profile') ?>" <?= url_is('customer/profile') ? 'aria-current="page"' : '' ?> data-i18n="Profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/inbox*') ? 'active' : '' ?>" href="<?= base_url('customer/inbox') ?>" <?= url_is('customer/inbox*') ? 'aria-current="page"' : '' ?> data-i18n="Inbox">Inbox</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link customer-nav-link <?= url_is('customer/settings') ? 'active' : '' ?>" href="<?= base_url('customer/settings') ?>" <?= url_is('customer/settings') ? 'aria-current="page"' : '' ?> data-i18n="Pengaturan">Pengaturan</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
