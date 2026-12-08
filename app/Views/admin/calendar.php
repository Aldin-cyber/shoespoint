<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalender - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= view('layouts/ui_styles') ?>
</head>
<body class="admin-body">
<?= view('layouts/admin_sidebar', ['activeMenu' => 'calendar']) ?>
<div class="admin-main">
    <?= view('layouts/admin_header', ['activeMenu' => 'calendar']) ?>
    <main class="container-fluid p-4 p-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-secondary mb-1" data-i18n="Jadwal operasional">Jadwal operasional</p>
                <h1 class="admin-page-title h2 mb-0" data-i18n="Kalender">Kalender</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-dark btn-sm" href="<?= base_url('admin/calendar?month=' . $previousMonth) ?>" aria-label="Bulan sebelumnya">‹</a>
                <strong><?= esc($monthTitle) ?></strong>
                <a class="btn btn-outline-dark btn-sm" href="<?= base_url('admin/calendar?month=' . $nextMonth) ?>" aria-label="Bulan berikutnya">›</a>
            </div>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" data-swal="success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" data-swal="error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('calendar_errors')): ?>
            <div class="alert alert-danger" data-swal="error">
                <?php foreach (session()->getFlashdata('calendar_errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-xl-8">
                <section class="admin-card bg-white p-3 p-md-4">
                    <div class="calendar-weekdays">
                        <?php foreach ($weekdays as $weekday): ?><div><?= esc($weekday) ?></div><?php endforeach; ?>
                    </div>
                    <div class="calendar-grid">
                        <?php foreach ($days as $day): ?>
                            <div class="calendar-day <?= $day === null ? 'is-empty' : '' ?>">
                                <?php if ($day !== null): ?>
                                    <span class="calendar-day-number"><?= esc($day) ?></span>
                                    <?php foreach (array_slice($eventsByDay[$day] ?? [], 0, 2) as $event): ?>
                                        <span class="calendar-event" title="<?= esc($event['title']) ?>"><?= esc($event['title']) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($eventsByDay[$day] ?? []) > 2): ?>
                                        <span class="calendar-more">+<?= count($eventsByDay[$day]) - 2 ?> lainnya</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
            <div class="col-xl-4">
                <section class="admin-card bg-white p-4">
                    <h2 class="h5 fw-semibold mb-3" data-i18n="Tambah jadwal">Tambah jadwal</h2>
                    <form action="<?= base_url('admin/calendar') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="event-title" data-i18n="Judul">Judul</label>
                            <input id="event-title" name="title" class="form-control" maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="event-start">Mulai</label>
                            <input id="event-start" name="start_at" type="datetime-local" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="event-end">Selesai (opsional)</label>
                            <input id="event-end" name="end_at" type="datetime-local" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="event-description" data-i18n="Catatan">Catatan</label>
                            <textarea id="event-description" name="description" class="form-control" rows="3" maxlength="2000"></textarea>
                        </div>
                        <button class="btn btn-dark w-100" type="submit" data-i18n="Simpan jadwal">Simpan jadwal</button>
                    </form>
                </section>
            </div>
        </div>

        <section class="admin-card bg-white mt-4">
            <div class="p-4 border-bottom"><h2 class="h5 fw-semibold mb-0" data-i18n="Agenda bulan ini">Agenda bulan ini</h2></div>
            <?php if ($events): ?>
                <div class="p-3 p-md-4 d-grid gap-3">
                    <?php foreach ($events as $event): ?>
                        <details class="calendar-event-editor">
                            <summary>
                                <span class="fw-semibold"><?= esc($event['title']) ?></span>
                                <span class="text-secondary ms-2"><?= esc(date('d/m/Y H:i', strtotime($event['start_at']))) ?></span>
                            </summary>
                            <div class="pt-3">
                                <form action="<?= base_url('admin/calendar/update/' . $event['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="row g-2">
                                        <div class="col-md-4"><label class="form-label" for="title-<?= esc($event['id']) ?>">Judul</label><input id="title-<?= esc($event['id']) ?>" name="title" class="form-control" value="<?= esc($event['title']) ?>" maxlength="150" required></div>
                                        <div class="col-md-4"><label class="form-label" for="start-<?= esc($event['id']) ?>">Mulai</label><input id="start-<?= esc($event['id']) ?>" name="start_at" type="datetime-local" class="form-control" value="<?= esc(date('Y-m-d\TH:i', strtotime($event['start_at']))) ?>" required></div>
                                        <div class="col-md-4"><label class="form-label" for="end-<?= esc($event['id']) ?>">Selesai</label><input id="end-<?= esc($event['id']) ?>" name="end_at" type="datetime-local" class="form-control" value="<?= $event['end_at'] ? esc(date('Y-m-d\TH:i', strtotime($event['end_at']))) : '' ?>"></div>
                                        <div class="col-12"><label class="form-label" for="description-<?= esc($event['id']) ?>">Catatan</label><textarea id="description-<?= esc($event['id']) ?>" name="description" class="form-control" rows="2" maxlength="2000"><?= esc($event['description']) ?></textarea></div>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <button class="btn btn-sm btn-dark" type="submit">Simpan perubahan</button>
                                </form>
                                        <form action="<?= base_url('admin/calendar/delete/' . $event['id']) ?>" method="post" data-swal-confirm="Jadwal ini akan dihapus.">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-secondary p-4 mb-0">Belum ada jadwal pada bulan ini.</p>
            <?php endif; ?>
        </section>
    </main>
</div>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
