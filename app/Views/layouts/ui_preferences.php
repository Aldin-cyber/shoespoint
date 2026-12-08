<?php
$currentTheme = session()->get('theme') ?? 'light';
$currentLanguage = session()->get('language') ?? 'id';
$isLoggedIn = (bool) session()->get('logged_in');
$settingsPath = session()->get('role') === 'admin' ? 'admin/settings' : 'customer/settings';
?>
<?php if ($isLoggedIn): ?>
    <form class="ui-preference-controls" action="<?= base_url($settingsPath) ?>" method="post" data-preference-form>
        <?= csrf_field() ?>
        <input type="hidden" name="theme" value="<?= esc($currentTheme) ?>" data-theme-value>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle>
            <span data-theme-label><?= $currentTheme === 'dark' ? 'Mode terang' : 'Mode gelap' ?></span>
        </button>
        <label class="visually-hidden" for="ui-language" data-i18n="Bahasa">Bahasa</label>
        <select id="ui-language" class="form-select form-select-sm" name="language" data-language-toggle>
            <option value="id" <?= $currentLanguage === 'id' ? 'selected' : '' ?>>ID</option>
            <option value="en" <?= $currentLanguage === 'en' ? 'selected' : '' ?>>EN</option>
        </select>
    </form>
<?php else: ?>
    <div class="ui-preference-controls">
        <button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle>
            <span data-theme-label>Mode gelap</span>
        </button>
        <label class="visually-hidden" for="ui-language" data-i18n="Bahasa">Bahasa</label>
        <select id="ui-language" class="form-select form-select-sm" data-language-toggle>
            <option value="id">ID</option>
            <option value="en">EN</option>
        </select>
    </div>
<?php endif; ?>
