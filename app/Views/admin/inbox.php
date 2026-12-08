<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inbox - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'inbox']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'inbox']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-secondary mb-1" data-i18n="Pesan customer">Pesan customer</p>
            <h1 class="admin-page-title h2 mb-0" data-i18n="Inbox">Inbox</h1>
        </div>
        <section class="admin-card bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0 js-data-table">
                    <thead class="table-light"><tr><th data-i18n="Subjek">Subjek</th><th data-i18n="Customer">Customer</th><th data-i18n="Pesan terakhir">Pesan terakhir</th><th data-i18n="Status">Status</th><th data-i18n="Update">Update</th><th class="no-sort">Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($conversations as $conversation): ?>
                        <tr>
                            <td class="fw-semibold"><a href="<?= base_url('admin/inbox/' . $conversation['id']) ?>"><?= esc($conversation['subject']) ?></a></td>
                            <td><?= esc($conversation['customer_name']) ?><br><small class="text-secondary"><?= esc($conversation['email']) ?></small></td>
                            <td><?= esc(substr((string) $conversation['last_message'], 0, 100)) ?></td>
                            <td>
                                <span class="badge <?= $conversation['status'] === 'open' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= esc($conversation['status']) ?></span>
                                <?php if ((int) $conversation['unread_count'] > 0): ?><span class="badge text-bg-dark"><?= esc($conversation['unread_count']) ?> baru</span><?php endif; ?>
                            </td>
                            <td data-order="<?= esc(strtotime($conversation['updated_at']), 'attr') ?>"><?= esc(date('d/m/Y H:i', strtotime($conversation['updated_at']))) ?></td>
                            <td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/inbox/' . $conversation['id']) ?>">Balas pesan</a></td>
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
