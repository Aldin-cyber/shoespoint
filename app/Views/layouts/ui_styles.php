<script>
    (function () {
        var serverTheme = <?= json_encode(session()->get('theme')) ?>;
        var serverLanguage = <?= json_encode(session()->get('language')) ?>;
        var theme = serverTheme || localStorage.getItem('shoespoint-theme') || 'light';
        var language = serverLanguage || localStorage.getItem('shoespoint-language') || 'id';
        document.documentElement.dataset.theme = theme;
        document.documentElement.lang = language;
    })();
</script>
<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
