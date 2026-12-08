<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($conversation['subject']) ?> - Inbox SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'inbox']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'inbox']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <a class="btn btn-sm btn-outline-dark mb-3" href="<?= base_url('admin/inbox') ?>" data-i18n="Kembali ke inbox">← Kembali ke inbox</a>
        <section class="admin-card bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 border-bottom">
                <div>
                    <p class="text-secondary small mb-1"><?= esc($conversation['customer_name']) ?> · <?= esc($conversation['email']) ?></p>
                    <h1 class="h4 fw-semibold mb-0"><?= esc($conversation['subject']) ?></h1>
                </div>
                <form action="<?= base_url('admin/inbox/' . $conversation['id'] . '/status') ?>" method="post" class="d-flex gap-2 align-items-center">
                    <?= csrf_field() ?>
                    <select class="form-select form-select-sm" name="status" aria-label="Status percakapan">
                        <option value="open" <?= $conversation['status'] === 'open' ? 'selected' : '' ?>>Open</option>
                        <option value="closed" <?= $conversation['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                    <button class="btn btn-sm btn-outline-dark" type="submit">Perbarui</button>
                </form>
            </div>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success m-3" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger m-3" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <div class="message-thread p-4">
                <?php foreach ($messages as $message): ?>
                    <article class="message-bubble <?= $message['sender_role'] === 'admin' ? 'message-own' : '' ?>">
                        <div class="d-flex justify-content-between gap-3 mb-2">
                            <strong><?= $message['sender_role'] === 'admin' ? 'Admin' : esc($conversation['customer_name']) ?></strong>
                            <time class="text-secondary small"><?= esc(date('d/m/Y H:i', strtotime($message['created_at']))) ?></time>
                        </div>
                        <p class="mb-0"><?= nl2br(esc($message['body'])) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if ($conversation['status'] === 'open'): ?>
                <form class="p-4 border-top" action="<?= base_url('admin/inbox/' . $conversation['id'] . '/reply') ?>" method="post">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold" for="reply" data-i18n="Balas customer">Balas customer</label>
                    <textarea id="reply" name="body" class="form-control mb-3" rows="3" maxlength="5000" required></textarea>
                    <button class="btn btn-dark" type="submit" data-i18n="Kirim balasan">Kirim balasan</button>
                </form>
            <?php else: ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 border-top">
                    <p class="text-secondary mb-0">Percakapan ditutup. Buka kembali percakapan untuk membalas customer.</p>
                    <form action="<?= base_url('admin/inbox/' . $conversation['id'] . '/status') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="status" value="open">
                        <button class="btn btn-outline-dark" type="submit">Buka kembali &amp; balas</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
