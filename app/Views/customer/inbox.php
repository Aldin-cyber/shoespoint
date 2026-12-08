<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inbox - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<?= view('layouts/customer_navbar') ?>
<main class="container py-4">
    <div class="mb-4">
        <p class="text-secondary mb-1">Bantuan toko</p>
        <h1 class="h3 fw-semibold mb-0" data-i18n="Inbox">Inbox</h1>
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger" data-swal="error">
            <?php foreach (session()->getFlashdata('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <section class="admin-card bg-white">
                <div class="p-4 border-bottom"><h2 class="h5 fw-semibold mb-0" data-i18n="Percakapan saya">Percakapan saya</h2></div>
                <?php if ($conversations): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($conversations as $conversation): ?>
                            <a class="list-group-item list-group-item-action p-4" href="<?= base_url('customer/inbox/' . $conversation['id']) ?>">
                                <div class="d-flex justify-content-between gap-3">
                                    <strong><?= esc($conversation['subject']) ?></strong>
                                    <span class="badge <?= $conversation['status'] === 'open' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= esc($conversation['status']) ?></span>
                                </div>
                                <p class="text-secondary small mt-2 mb-1"><?= esc(substr((string) $conversation['last_message'], 0, 140)) ?></p>
                                <small class="text-secondary"><?= esc(date('d/m/Y H:i', strtotime($conversation['updated_at']))) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-secondary p-4 mb-0">Belum ada percakapan. Kirim pesan jika membutuhkan bantuan.</p>
                <?php endif; ?>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="admin-card bg-white p-4">
                <h2 class="h5 fw-semibold mb-3" data-i18n="Hubungi toko">Hubungi toko</h2>
                <form action="<?= base_url('customer/inbox') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="subject" data-i18n="Subjek">Subjek</label>
                        <input id="subject" name="subject" class="form-control" value="<?= esc(old('subject')) ?>" maxlength="160" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="body" data-i18n="Pesan">Pesan</label>
                        <textarea id="body" name="body" class="form-control" rows="6" maxlength="5000" required><?= esc(old('body')) ?></textarea>
                    </div>
                    <button class="btn btn-dark w-100" type="submit" data-i18n="Kirim pesan">Kirim pesan</button>
                </form>
            </section>
        </div>
    </div>
</main>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
