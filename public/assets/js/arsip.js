(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initConfirmForms();
        initPasswordToggles();
        initDatePeriodSync();
        initEntryTypeSwitcher();
        initKategoriEditModal();
        initFileUploadDropzone();
        initPrintButtons();
        initDashboardCharts();
    });

    function initConfirmForms() {
        var modalEl = document.getElementById('globalConfirmModal');
        var msgEl = document.getElementById('globalConfirmMessage');
        var titleEl = document.getElementById('globalConfirmTitle');
        var okBtn = document.getElementById('globalConfirmAccept');
        var activeForm = null;
        var bsModal = (modalEl && typeof window.bootstrap !== 'undefined')
            ? new window.bootstrap.Modal(modalEl)
            : null;

        if (okBtn && bsModal) {
            okBtn.addEventListener('click', function () {
                if (!activeForm) return;
                var formToSubmit = activeForm;
                activeForm = null;
                formToSubmit.setAttribute('data-confirmed', '1');
                bsModal.hide();
                formToSubmit.submit();
            });
        }

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.getAttribute('data-confirmed') === '1') {
                    form.removeAttribute('data-confirmed');
                    return;
                }

                var message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                var title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
                var btnLabel = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
                var btnClass = form.getAttribute('data-confirm-variant') || 'btn-danger';

                if (bsModal && msgEl && okBtn) {
                    event.preventDefault();
                    activeForm = form;
                    if (titleEl) titleEl.textContent = title;
                    msgEl.textContent = message;
                    okBtn.textContent = btnLabel;
                    okBtn.className = 'btn btn-touch ' + btnClass;
                    bsModal.show();
                } else if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });
    }

    function initPasswordToggles() {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-toggle-password');
                var input = document.getElementById(targetId);
                if (!input) return;

                var icon = btn.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            });
        });
    }

    function initDatePeriodSync() {
        document.querySelectorAll('[data-sync-date]').forEach(function (dateInput) {
            var sync = function () {
                if (!dateInput.value) return;
                var parts = dateInput.value.split('-');
                if (parts.length !== 3) return;

                var year = parseInt(parts[0], 10);
                var month = parseInt(parts[1], 10);

                var monthSelect = document.getElementById(dateInput.getAttribute('data-month-target'));
                var yearInput = document.getElementById(dateInput.getAttribute('data-year-target'));

                if (monthSelect && month >= 1 && month <= 12) {
                    monthSelect.value = String(month);
                }
                if (yearInput && !Number.isNaN(year)) {
                    yearInput.value = String(year);
                }
            };

            dateInput.addEventListener('change', sync);
        });
    }

    function initEntryTypeSwitcher() {
        var switcher = document.getElementById('entry-type-switcher');
        if (!switcher) return;

        var form = document.getElementById('entry-surat-form');
        var dateInput = document.getElementById('entry_tanggal_arsip');
        var monthSelect = document.getElementById('entry_bulan_arsip');
        var yearInput = document.getElementById('entry_tahun_arsip');
        var dateLabel = document.getElementById('entry-date-label');
        var monthLabel = document.getElementById('entry-month-label');
        var yearLabel = document.getElementById('entry-year-label');
        var submitText = document.getElementById('entry-submit-text');

        var masukAction = switcher.getAttribute('data-masuk-action');
        var keluarAction = switcher.getAttribute('data-keluar-action');

        var applyType = function (jenis) {
            var isMasuk = jenis === 'masuk';
            if (form) {
                form.setAttribute('action', isMasuk ? masukAction : keluarAction);
            }
            if (dateInput) dateInput.setAttribute('name', isMasuk ? 'tanggal_masuk' : 'tanggal_keluar');
            if (monthSelect) monthSelect.setAttribute('name', isMasuk ? 'bulan_masuk' : 'bulan_keluar');
            if (yearInput) yearInput.setAttribute('name', isMasuk ? 'tahun_masuk' : 'tahun_keluar');

            if (dateLabel) dateLabel.textContent = isMasuk ? 'Tanggal Masuk' : 'Tanggal Keluar';
            if (monthLabel) monthLabel.textContent = isMasuk ? 'Bulan Masuk' : 'Bulan Keluar';
            if (yearLabel) yearLabel.textContent = isMasuk ? 'Tahun Masuk' : 'Tahun Keluar';
            if (submitText) submitText.textContent = isMasuk ? 'Simpan Surat Masuk' : 'Simpan Surat Keluar';
        };

        switcher.querySelectorAll('input[name="jenis_surat_toggle"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (radio.checked) {
                    applyType(radio.value);
                }
            });
            if (radio.checked) {
                applyType(radio.value);
            }
        });
    }

    function initKategoriEditModal() {
        var modalEl = document.getElementById('modalEditKategori');
        if (!modalEl) return;

        var form = document.getElementById('formEditKategori');
        var inputNama = document.getElementById('edit_nama_kategori');
        var inputKode = document.getElementById('edit_kode');
        var inputWarna = document.getElementById('edit_warna');
        var inputDeskripsi = document.getElementById('edit_deskripsi');
        var inputActive = document.getElementById('edit_is_active');

        document.querySelectorAll('[data-edit-kategori]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (form) form.setAttribute('action', btn.getAttribute('data-action') || '');
                if (inputNama) inputNama.value = btn.getAttribute('data-nama') || '';
                if (inputKode) inputKode.value = btn.getAttribute('data-kode') || '';
                if (inputWarna) inputWarna.value = btn.getAttribute('data-warna') || 'primary';
                if (inputDeskripsi) inputDeskripsi.value = btn.getAttribute('data-deskripsi') || '';
                if (inputActive) inputActive.checked = btn.getAttribute('data-active') === '1';
            });
        });
    }

    function initFileUploadDropzone() {
        document.querySelectorAll('input[type="file"][data-max-mb]').forEach(function (input) {
            var hint = document.getElementById(input.getAttribute('data-hint-target'));
            var dropzone = input.closest('[data-dropzone]');

            var updatePreview = function () {
                if (!hint) return;
                if (!input.files || !input.files[0]) {
                    hint.textContent = '';
                    return;
                }
                var file = input.files[0];
                var sizeMb = file.size / (1024 * 1024);
                var maxMb = parseFloat(input.getAttribute('data-max-mb') || '10');
                var sizeLabel = sizeMb >= 1
                    ? sizeMb.toFixed(2) + ' MB'
                    : (file.size / 1024).toFixed(1) + ' KB';

                if (sizeMb > maxMb) {
                    hint.className = 'small text-danger mt-2 fw-semibold';
                    hint.textContent = 'Ukuran berkas (' + sizeLabel + ') melebihi batas maksimal ' + maxMb + ' MB. Pilih berkas yang lebih kecil.';
                } else {
                    hint.className = 'small text-success mt-2 fw-semibold';
                    hint.textContent = 'Siap diunggah: ' + file.name + ' (' + sizeLabel + ')';
                }
            };

            input.addEventListener('change', updatePreview);

            if (dropzone) {
                dropzone.addEventListener('click', function (e) {
                    if (e.target !== input) {
                        input.click();
                    }
                });
                ['dragenter', 'dragover'].forEach(function (evtName) {
                    dropzone.addEventListener(evtName, function (e) {
                        e.preventDefault();
                        dropzone.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(function (evtName) {
                    dropzone.addEventListener(evtName, function (e) {
                        e.preventDefault();
                        dropzone.classList.remove('is-dragover');
                    });
                });
                dropzone.addEventListener('drop', function (e) {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                        input.files = e.dataTransfer.files;
                        updatePreview();
                    }
                });
            }
        });
    }

    function initPrintButtons() {
        document.querySelectorAll('[data-print-page]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                window.print();
            });
        });
    }

    function initDashboardCharts() {
        if (typeof window.Chart === 'undefined') return;
        var isCompact = window.innerWidth < 576;
        var rootFontPx = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 16;
        var chartFont = isCompact ? 11 : Math.round(rootFontPx * 0.86);
        var legendBox = isCompact ? 11 : Math.round(rootFontPx * 0.85);
        var barThickness = isCompact ? 14 : Math.round(rootFontPx * 1.55);

        var monthlyEl = document.getElementById('monthlyChartCanvas');
        var monthlyJson = document.getElementById('chart-data-monthly');
        if (monthlyEl && monthlyJson) {
            try {
                var mData = JSON.parse(monthlyJson.textContent || '{}');
                new window.Chart(monthlyEl.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: mData.labels || [],
                        datasets: [
                            {
                                label: 'Surat Masuk',
                                data: mData.masuk || [],
                                backgroundColor: 'rgba(29, 78, 216, 0.85)',
                                borderRadius: 6,
                                maxBarThickness: barThickness
                            },
                            {
                                label: 'Surat Keluar',
                                data: mData.keluar || [],
                                backgroundColor: 'rgba(5, 150, 105, 0.85)',
                                borderRadius: 6,
                                maxBarThickness: barThickness
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: legendBox,
                                    usePointStyle: true,
                                    font: { size: chartFont }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, font: { size: chartFont } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: chartFont } }
                            }
                        }
                    }
                });
            } catch (e) {
                // Ignore malformed chart payload
            }
        }

        var categoryEl = document.getElementById('categoryChartCanvas');
        var categoryJson = document.getElementById('chart-data-category');
        if (categoryEl && categoryJson) {
            try {
                var cData = JSON.parse(categoryJson.textContent || '{}');
                var palette = [
                    '#1d4ed8', '#059669', '#0284c7', '#d97706',
                    '#dc2626', '#475569', '#7c3aed', '#0d9488'
                ];
                new window.Chart(categoryEl.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: cData.labels || [],
                        datasets: [{
                            data: cData.totals || [],
                            backgroundColor: palette,
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: legendBox,
                                    padding: Math.round(rootFontPx * 0.75),
                                    font: { size: chartFont }
                                }
                            }
                        }
                    }
                });
            } catch (e) {
                // Ignore malformed chart payload
            }
        }
    }
})();
