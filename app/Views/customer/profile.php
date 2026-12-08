<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-card { border:1px solid #ecece8; border-radius:14px; }
        .profile-avatar { width:96px; height:96px; object-fit:cover; border-radius:50%; background:#eee; }
        #profileEditModal form { display:flex; flex:1 1 auto; flex-direction:column; min-height:0; }
        #profileEditModal .modal-body { flex:1 1 auto; min-height:0; overflow-y:auto; overscroll-behavior:contain; }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<?php
$profileSuccess = session()->getFlashdata('profile_success');
$profileError = session()->getFlashdata('profile_error');
$profileErrors = session()->getFlashdata('profile_errors') ?: [];
$passwordSuccess = session()->getFlashdata('password_success');
$passwordError = session()->getFlashdata('password_error');
$passwordErrors = session()->getFlashdata('password_errors') ?: [];
$whatsappLink = preg_replace('/\D+/', '', (string) ($user['whatsapp'] ?? ''));
if (str_starts_with($whatsappLink, '0')) {
    $whatsappLink = '62' . substr($whatsappLink, 1);
}
?>
<main class="container py-5">
    <div class="mb-4">
        <p class="text-secondary mb-1">Pengaturan akun</p>
        <h1 class="h2 fw-bold mb-0">Profil Saya</h1>
    </div>

    <?php if ($profileSuccess): ?>
        <div class="alert alert-success" data-swal="success"><?= esc($profileSuccess) ?></div>
    <?php endif; ?>
    <?php if ($passwordSuccess): ?>
        <div class="alert alert-success" data-swal="success"><?= esc($passwordSuccess) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <section class="profile-card bg-white p-4 p-md-5">
                <div class="d-flex flex-wrap align-items-center gap-4">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img class="profile-avatar" src="<?= base_url('uploads/profiles/' . rawurlencode($user['profile_image'])) ?>" alt="Foto profil">
                    <?php else: ?>
                        <div class="profile-avatar d-flex align-items-center justify-content-center fw-bold fs-2 text-secondary">
                            <?= esc(strtoupper(substr($user['name'], 0, 1))) ?>
                        </div>
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <p class="text-secondary mb-1">Nama</p>
                        <h2 class="h4 fw-semibold mb-0"><?= esc($user['name']) ?></h2>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-dark" type="button" data-bs-toggle="modal" data-bs-target="#profileEditModal">
                            Edit Profil
                        </button>
                        <button class="btn btn-outline-dark" type="button" data-bs-toggle="modal" data-bs-target="#passwordModal">
                            Ganti Password
                        </button>
                        <a class="btn btn-outline-danger" href="<?= base_url('logout') ?>" data-i18n="Keluar">Keluar</a>
                    </div>
                </div>
                <hr class="my-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="text-secondary mb-1">Alamat pengiriman</p>
                        <?php if (!empty($user['province'])): ?>
                            <p class="mb-1">
                                <?= esc($user['village'] ?? '') ?>, <?= esc($user['district'] ?? '') ?><br>
                                <?= esc($user['city'] ?? '') ?>, <?= esc($user['province']) ?>
                            </p>
                            <p class="small text-secondary mb-0"><?= esc($user['address_description'] ?? '') ?></p>
                        <?php else: ?>
                            <p class="mb-0"><?= esc($user['address'] ?? 'Alamat belum ditambahkan.') ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <p class="text-secondary mb-1">WhatsApp</p>
                        <?php if ($whatsappLink !== ''): ?>
                            <a href="https://wa.me/<?= esc($whatsappLink, 'attr') ?>" target="_blank" rel="noopener"><?= esc($user['whatsapp']) ?></a>
                        <?php else: ?>
                            <p class="mb-2">Belum ditambahkan.</p>
                        <?php endif; ?>
                        <?php if (!empty($user['map_url'])): ?>
                            <p class="text-secondary mb-1 mt-3">Lokasi</p>
                            <a href="<?= esc($user['map_url'], 'attr') ?>" target="_blank" rel="noopener">Lihat di Google Maps</a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<div class="modal fade" id="profileEditModal" tabindex="-1" aria-labelledby="profileEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-semibold" id="profileEditModalLabel">Edit Profil</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="<?= base_url('customer/profile/update') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <?php if ($profileError): ?>
                        <div class="alert alert-danger"><?= esc($profileError) ?></div>
                    <?php endif; ?>
                    <?php if ($profileErrors): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($profileErrors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="user_id">ID Customer</label>
                        <input id="user_id" type="text" class="form-control" value="<?= esc($user['id']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Nama lengkap</label>
                        <input id="name" name="name" class="form-control" value="<?= esc(old('name', $user['name'])) ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input id="email" type="email" class="form-control" value="<?= esc($user['email']) ?>" readonly>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="province">Provinsi</label>
                            <input id="province" name="province" class="form-control" value="<?= esc(old('province', $user['province'] ?? '')) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="city">Kota/Kabupaten</label>
                            <input id="city" name="city" class="form-control" value="<?= esc(old('city', $user['city'] ?? '')) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="district">Kecamatan</label>
                            <input id="district" name="district" class="form-control" value="<?= esc(old('district', $user['district'] ?? '')) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="village">Desa/Kelurahan</label>
                            <input id="village" name="village" class="form-control" value="<?= esc(old('village', $user['village'] ?? '')) ?>" maxlength="100" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold" for="address_description">Deskripsi alamat</label>
                        <textarea id="address_description" name="address_description" class="form-control" rows="3" maxlength="1000" placeholder="Nama jalan, nomor rumah, RT/RW, patokan" required><?= esc(old('address_description', $user['address_description'] ?? '')) ?></textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold" for="whatsapp">Nomor WhatsApp</label>
                        <input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" class="form-control" value="<?= esc(old('whatsapp', $user['whatsapp'] ?? '')) ?>" maxlength="24" placeholder="Contoh: 08xxxxxxxxxx" required>
                        <small class="form-text">Masukkan nomor aktif, boleh menggunakan awalan 0 atau +62.</small>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold" for="map_url">Link lokasi Google Maps <span class="text-secondary fw-normal">(opsional)</span></label>
                        <input id="map_url" name="map_url" type="url" class="form-control" value="<?= esc(old('map_url', $user['map_url'] ?? '')) ?>" maxlength="2048" placeholder="https://maps.app.goo.gl/...">
                        <small class="form-text">Salin link lokasi dari aplikasi Google Maps.</small>
                    </div>
                    <div class="mt-3">
                        <label for="profile_image" class="form-label fw-semibold">Foto profil</label>
                        <input id="profile_image" type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-text">JPG, PNG, atau WEBP; maksimal 2 MB.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-dark" type="submit">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-semibold" id="passwordModalLabel">Ganti Password</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="<?= base_url('customer/profile/password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <?php if ($passwordError): ?>
                        <div class="alert alert-danger"><?= esc($passwordError) ?></div>
                    <?php endif; ?>
                    <?php if ($passwordErrors): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($passwordErrors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <p class="text-secondary">Gunakan password baru minimal 6 karakter.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="current_password">Password saat ini</label>
                        <input id="current_password" type="password" name="current_password" class="form-control" autocomplete="current-password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="new_password">Password baru</label>
                        <input id="new_password" type="password" name="new_password" class="form-control" minlength="6" autocomplete="new-password" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" for="confirm_password">Konfirmasi password baru</label>
                        <input id="confirm_password" type="password" name="confirm_password" class="form-control" minlength="6" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-dark" type="submit">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('layouts/ui_scripts') ?>
<?php if ($profileError || $profileErrors): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('profileEditModal')).show();
        });
    </script>
<?php elseif ($passwordError || $passwordErrors): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('passwordModal')).show();
        });
    </script>
<?php endif; ?>
</body>
</html>
