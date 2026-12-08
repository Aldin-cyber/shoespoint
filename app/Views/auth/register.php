<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SHOESPOINT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: #f3f3f1;
            color: #171717;
            font-family: Arial, sans-serif;
        }
        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(320px, 1fr) minmax(420px, 560px);
        }
        .auth-brand {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            background: #171717;
            color: white;
        }
        .brand-link {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .brand-copy h1 {
            max-width: 520px;
            margin: 0;
            font-size: clamp(48px, 7vw, 92px);
            line-height: .9;
            letter-spacing: -5px;
        }
        .brand-copy p {
            margin: 24px 0 0;
            color: #bcbcbc;
            font-size: 18px;
        }
        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .auth-card {
            width: 100%;
            max-width: 390px;
        }
        .auth-card h2 {
            margin-bottom: 8px;
            font-size: 36px;
            font-weight: 800;
        }
        .form-control {
            min-height: 52px;
            border: 1px solid #d8d8d4;
            border-radius: 8px;
        }
        .form-control:focus {
            border-color: #171717;
            box-shadow: 0 0 0 3px rgba(23, 23, 23, .08);
        }
        .btn-auth {
            min-height: 52px;
            border: 0;
            border-radius: 8px;
            background: #171717;
            font-weight: 700;
        }
        .btn-auth:hover {
            background: #343434;
        }
        .auth-link {
            color: #171717;
            font-weight: 700;
        }
        @media (max-width: 850px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-brand {
                min-height: 220px;
                padding: 28px;
            }
            .brand-copy h1 {
                font-size: 44px;
                letter-spacing: -2px;
            }
            .brand-copy p { display: none; }
            .auth-panel { padding: 44px 24px; }
        }
    </style>
    <?= view('layouts/ui_styles') ?>
</head>
<body>
<main class="auth-shell">
    <div class="auth-page-controls"><?= view('layouts/ui_preferences') ?></div>
    <section class="auth-brand">
        <a class="brand-link" href="<?= base_url('/') ?>">SHOESPOINT.</a>
        <div class="brand-copy">
            <h1>YOUR NEXT<br>PAIR STARTS HERE.</h1>
            <p>Buat akun dan temukan koleksi sepatu favoritmu.</p>
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <h2 data-i18n="Buat Akun">Buat Akun</h2>
            <p class="text-secondary mb-4" data-i18n="Daftar untuk mulai berbelanja di SHOESPOINT.">Daftar untuk mulai berbelanja di SHOESPOINT.</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger" data-swal="error">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="name" data-i18n="Nama lengkap">Nama lengkap</label>
                    <input id="name" type="text" name="name"
                        class="form-control"
                        value="<?= esc(old('name')) ?>"
                        placeholder="Nama lengkap" minlength="3" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email" data-i18n="Email">Email</label>
                    <input id="email" type="email" name="email"
                        class="form-control"
                        value="<?= esc(old('email')) ?>"
                        placeholder="nama@email.com" data-i18n-placeholder="nama@email.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold" for="password" data-i18n="Password">Password</label>
                    <div class="input-group password-input-group">
                        <input id="password" type="password" name="password"
                            class="form-control" autocomplete="new-password"
                            placeholder="Minimal 6 karakter" data-i18n-placeholder="Minimal 6 karakter" minlength="6" required>
                        <button class="btn btn-outline-secondary" type="button" data-password-toggle
                            aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">Tampilkan</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-auth w-100" data-i18n="Daftar sekarang">
                    Daftar sekarang
                </button>
            </form>

            <p class="text-center mt-4 mb-0">
                <span data-i18n="Sudah punya akun?">Sudah punya akun?</span>
                <a class="auth-link" href="<?= base_url('login') ?>" data-i18n="Masuk">Masuk</a>
            </p>
        </div>
    </section>
</main>
<?= view('layouts/ui_scripts') ?>
</body>
</html>
