document.addEventListener('DOMContentLoaded', function () {
    var translations = {
        en: {
            'Dashboard': 'Dashboard',
            'Produk': 'Products',
            'Kategori': 'Categories',
            'Pesanan': 'Orders',
            'Pengguna': 'Users',
            'Kalender': 'Calendar',
            'Inbox': 'Inbox',
            'Pengaturan': 'Settings',
            'Belanja': 'Shop',
            'Keranjang': 'Cart',
            'Profil': 'Profile',
            'Keluar': 'Sign out',
            'Lihat Website': 'View website',
            'Menu utama': 'Main menu',
            'Administrator': 'Administrator',
            'Mode gelap': 'Dark mode',
            'Mode terang': 'Light mode',
            'Pengaturan akun': 'Account settings',
            'Preferensi akun': 'Account preferences',
            'Simpan pengaturan': 'Save settings',
            'Bahasa': 'Language',
            'Tema': 'Theme',
            'Terang': 'Light',
            'Gelap': 'Dark',
            'Masuk': 'Sign in',
            'Daftar sekarang': 'Create account',
            'Tampilkan': 'Show',
            'Sembunyikan': 'Hide',
            'Filter kolom': 'Column filters',
            'Hapus filter': 'Clear filters',
            'Ekspor CSV': 'Export CSV',
            'Omzet': 'Revenue',
            'Pesanan bulan ini': 'Orders this month',
            'Penjualan 7 hari terakhir': 'Sales in the last 7 days',
            'Pesanan terbaru': 'Recent orders',
            'Produk terlaris': 'Top products',
            'Admin': 'Admin',
            'Ringkasan toko': 'Store overview',
            'Omzet pesanan selain yang dibatalkan.': 'Revenue excluding cancelled orders.',
            '7 hari': '7 days',
            'Customer': 'Customers',
            'Buat Akun': 'Create account',
            'Masuk untuk Belanja': 'Sign in to shop',
            'Daftar Customer': 'Create customer account',
            'Temukan langkah terbaikmu': 'Find your next step',
            'Temukan sepatu pilihan dengan gaya dan kenyamanan yang cocok untuk setiap langkah.': 'Find shoes that match your style and comfort for every step.',
            'Pilihan berkualitas': 'Quality selection',
            'Belanja mudah': 'Easy shopping',
            'Pesanan terpantau': 'Track your orders',
            'Masukkan email dan password akunmu.': 'Enter your email and password.',
            'Nama lengkap': 'Full name',
            'Email': 'Email',
            'Password': 'Password',
            'Sudah punya akun?': 'Already have an account?',
            'Belum punya akun?': 'New to SHOESPOINT?',
            'Daftar untuk mulai berbelanja di SHOESPOINT.': 'Create an account to start shopping at SHOESPOINT.',
            'Kalender operasional': 'Operations calendar',
            'Jadwal operasional': 'Operations schedule',
            'Agenda bulan ini': 'This month',
            'Tambah jadwal': 'Add event',
            'Simpan jadwal': 'Save event',
            'Subjek': 'Subject',
            'Pesan': 'Message',
            'Percakapan saya': 'My conversations',
            'Hubungi toko': 'Contact the store',
            'Kirim pesan': 'Send message',
            'Kirim balasan': 'Send reply',
            'Kembali ke inbox': 'Back to inbox',
            'Balas customer': 'Reply to customer',
            'Pesan customer': 'Customer messages',
            'Kelola akses toko': 'Manage store access',
            'Nama': 'Name',
            'Peran': 'Role',
            'Terdaftar': 'Joined',
            'Ubah peran': 'Change role',
            'Simpan': 'Save',
            'Invoice': 'Invoice',
            'Total': 'Total',
            'Tanggal': 'Date',
            'Ukuran': 'Sizes',
            'Warna': 'Colors',
            'Harga': 'Price',
            'Stok': 'Stock',
            'Aksi': 'Actions',
            'Nama Kategori': 'Category name',
            'Perbarui Status': 'Update status',
            'Judul': 'Title',
            'Catatan': 'Notes',
            'Pesan terakhir': 'Latest message',
            'Status': 'Status',
            'Update': 'Updated',
            'Filter': 'Filter',
            'Cetak laporan': 'Print report'
        }
    };
    var currentLanguage = document.documentElement.lang === 'en' ? 'en' : 'id';
    function translatePage(language) {
        var dictionary = translations[language] || {};
        document.querySelectorAll('[data-i18n]').forEach(function (element) {
            var key = element.dataset.i18n;
            element.textContent = language === 'en' ? (dictionary[key] || key) : key;
        });
        document.querySelectorAll('[data-i18n-placeholder]').forEach(function (element) {
            var key = element.dataset.i18nPlaceholder;
            element.placeholder = language === 'en' ? (dictionary[key] || key) : key;
        });
    }

    function csvValue(value) {
        var text = String(value).replace(/\r?\n/g, ' ').trim();
        if (/^[\t ]*[=+\-@]/.test(text)) text = "'" + text;
        return '"' + text.replace(/"/g, '""') + '"';
    }

    document.querySelectorAll('[data-language-toggle]').forEach(function (select) {
        select.value = currentLanguage;
        select.addEventListener('change', function () {
            currentLanguage = select.value === 'en' ? 'en' : 'id';
            document.documentElement.lang = currentLanguage;
            localStorage.setItem('shoespoint-language', currentLanguage);
            translatePage(currentLanguage);

            var form = select.closest('[data-preference-form]');
            if (form) form.requestSubmit();
        });
    });

    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
        var label = button.querySelector('[data-theme-label]');
        var currentTheme = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
        if (label) {
            label.textContent = currentTheme === 'dark'
                ? (currentLanguage === 'en' ? 'Light mode' : 'Mode terang')
                : (currentLanguage === 'en' ? 'Dark mode' : 'Mode gelap');
        }

        button.addEventListener('click', function () {
            currentTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = currentTheme;
            localStorage.setItem('shoespoint-theme', currentTheme);
            if (label) {
                label.textContent = currentTheme === 'dark'
                    ? (currentLanguage === 'en' ? 'Light mode' : 'Mode terang')
                    : (currentLanguage === 'en' ? 'Dark mode' : 'Mode gelap');
            }

            var form = button.closest('[data-preference-form]');
            if (form) {
                form.querySelector('[data-theme-value]').value = currentTheme;
                form.requestSubmit();
            }
        });
    });
    translatePage(currentLanguage);

    var paymentSelect = document.querySelector('[data-payment-method]');
    if (paymentSelect) {
        var paymentDestinations = document.querySelectorAll('[data-payment-destination]');

        function updatePaymentInstructions() {
            var method = paymentSelect.value;

            paymentDestinations.forEach(function (destination) {
                destination.classList.toggle('d-none', destination.dataset.paymentDestination !== method);
            });
        }

        paymentSelect.addEventListener('change', updatePaymentInstructions);
        updatePaymentInstructions();
    }

    var tables = document.querySelectorAll('table.js-data-table');
    if (tables.length && !window.DataTable) {
        console.error('DataTables is not available; interactive tables could not be initialized.');
    } else if (window.DataTable) {
        tables.forEach(function (table, tableIndex) {
            if (window.DataTable.isDataTable(table)) return;

            var dataTable = new window.DataTable(table, {
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                autoWidth: false,
                order: [],
                columnDefs: [
                    { targets: 'no-sort', orderable: false, searchable: false }
                ],
                layout: {
                    topStart: 'pageLength',
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                language: {
                    search: currentLanguage === 'en' ? 'Search:' : 'Cari:',
                    searchPlaceholder: currentLanguage === 'en' ? 'Search data...' : 'Cari data...',
                    lengthMenu: currentLanguage === 'en' ? 'Show _MENU_ rows' : 'Tampilkan _MENU_ baris',
                    info: currentLanguage === 'en' ? 'Showing _START_–_END_ of _TOTAL_ entries' : 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: currentLanguage === 'en' ? 'No data to display' : 'Tidak ada data untuk ditampilkan',
                    infoFiltered: currentLanguage === 'en' ? '(filtered from _MAX_ total entries)' : '(difilter dari _MAX_ total data)',
                    zeroRecords: currentLanguage === 'en' ? 'No matching records found' : 'Data tidak ditemukan',
                    emptyTable: currentLanguage === 'en' ? 'No data available' : 'Belum ada data',
                    paginate: {
                        first: currentLanguage === 'en' ? 'First' : 'Pertama',
                        last: currentLanguage === 'en' ? 'Last' : 'Terakhir',
                        next: currentLanguage === 'en' ? 'Next' : 'Berikutnya',
                        previous: currentLanguage === 'en' ? 'Previous' : 'Sebelumnya'
                    }
                }
            });

            var wrapper = table.closest('.dt-container');
            var tableLayout = wrapper ? wrapper.querySelector('.dt-layout-table') : null;
            if (!wrapper || !tableLayout) {
                console.error('DataTables did not create its expected table layout.');
                return;
            }

            var toolbar = document.createElement('div');
            toolbar.className = 'data-table-toolbar d-flex flex-wrap justify-content-end gap-2 px-3 pt-3';

            var filterPanel = document.createElement('div');
            filterPanel.id = 'data-table-filters-' + (tableIndex + 1);
            filterPanel.className = 'data-table-filters row g-2 mx-0 px-3 pt-3 d-none';

            var filterButton = document.createElement('button');
            filterButton.type = 'button';
            filterButton.className = 'btn btn-sm btn-outline-secondary';
            filterButton.textContent = currentLanguage === 'en' ? 'Column filters' : 'Filter kolom';
            filterButton.setAttribute('aria-controls', filterPanel.id);
            filterButton.setAttribute('aria-expanded', 'false');
            filterButton.addEventListener('click', function () {
                var isExpanded = filterButton.getAttribute('aria-expanded') === 'true';
                filterButton.setAttribute('aria-expanded', String(!isExpanded));
                filterPanel.classList.toggle('d-none', isExpanded);
            });

            var resetButton = document.createElement('button');
            resetButton.type = 'button';
            resetButton.className = 'btn btn-sm btn-outline-secondary';
            resetButton.textContent = currentLanguage === 'en' ? 'Clear filters' : 'Hapus filter';
            resetButton.addEventListener('click', function () {
                dataTable.search('');
                dataTable.columns().every(function () {
                    this.search('');
                });
                filterPanel.querySelectorAll('input').forEach(function (input) {
                    input.value = '';
                });
                dataTable.draw();
            });

            var exportButton = document.createElement('button');
            exportButton.type = 'button';
            exportButton.className = 'btn btn-sm btn-dark';
            exportButton.textContent = currentLanguage === 'en' ? 'Export CSV' : 'Ekspor CSV';
            exportButton.addEventListener('click', function () {
                var headers = Array.from(table.tHead.rows[0].cells);
                var exportColumns = headers
                    .map(function (header, index) {
                        return header.classList.contains('no-sort') ? null : index;
                    })
                    .filter(function (index) {
                        return index !== null;
                    });
                var rows = dataTable.rows({ search: 'applied' }).nodes().toArray();
                var csvRows = [exportColumns.map(function (index) {
                    return csvValue(headers[index].innerText.trim());
                }).join(',')];

                rows.forEach(function (row) {
                    csvRows.push(exportColumns.map(function (index) {
                        var cell = row.cells[index];
                        var select = cell.querySelector('select');
                        var input = cell.querySelector('input');
                        var value = select
                            ? select.options[select.selectedIndex].text
                            : (input ? input.value : cell.innerText.trim());
                        return csvValue(value);
                    }).join(','));
                });

                var blob = new Blob(['\uFEFF' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8' });
                var downloadUrl = URL.createObjectURL(blob);
                var link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'shoespoint-data.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(function () {
                    URL.revokeObjectURL(downloadUrl);
                }, 1000);
            });

            Array.from(table.tHead.rows[0].cells).forEach(function (header, columnIndex) {
                if (header.classList.contains('no-sort')) return;

                var label = header.innerText.trim();
                var field = document.createElement('div');
                field.className = 'col-12 col-sm-6 col-lg-3';

                var input = document.createElement('input');
                input.type = 'search';
                input.className = 'form-control form-control-sm';
                input.placeholder = (currentLanguage === 'en' ? 'Filter ' : 'Filter ') + label.toLowerCase();
                input.setAttribute('aria-label', (currentLanguage === 'en' ? 'Filter column ' : 'Filter kolom ') + label);
                input.addEventListener('input', function () {
                    dataTable.column(columnIndex).search(input.value).draw();
                });
                field.appendChild(input);
                filterPanel.appendChild(field);
            });

            toolbar.appendChild(filterButton);
            toolbar.appendChild(resetButton);
            toolbar.appendChild(exportButton);
            wrapper.insertBefore(toolbar, tableLayout);
            wrapper.insertBefore(filterPanel, tableLayout);
        });
    }

    var salesChartCanvas = document.getElementById('salesChart');
    if (salesChartCanvas && !window.Chart) {
        console.error('Chart.js is not available; the sales chart could not be initialized.');
    } else if (salesChartCanvas) {
        var salesChartData = JSON.parse(salesChartCanvas.dataset.salesChart);
        var themeStyles = window.getComputedStyle(document.documentElement);
        var chartBrand = themeStyles.getPropertyValue('--sp-brand').trim() || '#6D28D9';
        var chartAccent = themeStyles.getPropertyValue('--sp-accent').trim() || '#06B6D4';
        var chartText = themeStyles.getPropertyValue('--sp-ink').trim() || '#111827';
        var chartGrid = document.documentElement.dataset.theme === 'dark'
            ? 'rgba(255, 255, 255, .12)'
            : 'rgba(17, 24, 39, .1)';
        new window.Chart(salesChartCanvas, {
            type: 'line',
            data: {
                labels: salesChartData.labels,
                datasets: [
                    {
                        label: currentLanguage === 'en' ? 'Revenue' : 'Omzet',
                        data: salesChartData.revenue,
                        yAxisID: 'revenue',
                        borderColor: chartBrand,
                        backgroundColor: document.documentElement.dataset.theme === 'dark'
                            ? 'rgba(139, 92, 246, .2)'
                            : 'rgba(109, 40, 217, .12)',
                        fill: true,
                        tension: .35
                    },
                    {
                        label: currentLanguage === 'en' ? 'Orders' : 'Pesanan',
                        data: salesChartData.orders,
                        yAxisID: 'orders',
                        borderColor: chartAccent,
                        backgroundColor: chartAccent,
                        tension: .35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                color: chartText,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { color: chartText } },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                var value = context.parsed.y || 0;
                                return context.dataset.label === (currentLanguage === 'en' ? 'Revenue' : 'Omzet')
                                    ? (currentLanguage === 'en' ? 'Revenue: Rp ' : 'Omzet: Rp ') + new Intl.NumberFormat(currentLanguage === 'en' ? 'en-US' : 'id-ID').format(value)
                                    : (currentLanguage === 'en' ? 'Orders: ' : 'Pesanan: ') + value;
                            }
                        }
                    }
                },
                scales: {
                    x: { ticks: { color: chartText }, grid: { display: false } },
                    revenue: {
                        beginAtZero: true,
                        grid: { color: chartGrid },
                        ticks: {
                            color: chartText,
                            callback: function (value) {
                                return 'Rp ' + new Intl.NumberFormat(currentLanguage === 'en' ? 'en-US' : 'id-ID', { notation: 'compact' }).format(value);
                            }
                        }
                    },
                    orders: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { precision: 0, color: chartText }
                    }
                }
            }
        });

    }

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        var inputId = button.getAttribute('aria-controls');
        var input = inputId ? document.getElementById(inputId) : null;

        if (!(input instanceof HTMLInputElement)) {
            console.error('Password visibility control is missing its input field.');
            return;
        }

        button.addEventListener('click', function () {
            var isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            button.textContent = isVisible
                ? (currentLanguage === 'en' ? 'Show' : 'Tampilkan')
                : (currentLanguage === 'en' ? 'Hide' : 'Sembunyikan');
            button.setAttribute('aria-label', isVisible
                ? (currentLanguage === 'en' ? 'Show password' : 'Tampilkan kata sandi')
                : (currentLanguage === 'en' ? 'Hide password' : 'Sembunyikan kata sandi'));
            button.setAttribute('aria-pressed', String(!isVisible));
        });
    });

    document.querySelectorAll('[data-swal]').forEach(function (alert) {
        if (!window.Swal) return;

        var type = alert.dataset.swal === 'success' ? 'success' : 'error';
        var message = alert.innerText.trim();
        if (!message) return;

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: type,
            title: type === 'success' ? 'Berhasil' : 'Perlu diperiksa',
            text: message,
            showConfirmButton: false,
            timer: 4200,
            timerProgressBar: true
        });
        alert.remove();
    });

    document.querySelectorAll('form[data-swal-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.Swal || form.dataset.confirmed === 'true') return;

            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: form.dataset.swalConfirm || 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--sp-brand').trim() || '#6D28D9',
                cancelButtonColor: '#7b8790'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.requestSubmit();
                }
            });
        });

    });

    document.querySelectorAll('[data-print-report]').forEach(function (button) {
        button.addEventListener('click', function () {
            window.print();
        });
    });
});
