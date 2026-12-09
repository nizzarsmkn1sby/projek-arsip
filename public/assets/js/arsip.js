(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initConfirmForms();
        initPasswordToggles();
        initCustomDatePickers();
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

    function initCustomDatePickers() {
        var dateInputs = document.querySelectorAll('input[type="date"]');
        if (!dateInputs.length) return;

        var monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        var dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        var openPopover = null;

        function pad2(num) {
            return num < 10 ? '0' + num : String(num);
        }

        function parseIsoDate(iso) {
            if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return null;
            var p = iso.split('-');
            var y = parseInt(p[0], 10);
            var m = parseInt(p[1], 10);
            var d = parseInt(p[2], 10);
            var dt = new Date(y, m - 1, d);
            if (dt.getFullYear() !== y || dt.getMonth() !== m - 1 || dt.getDate() !== d) return null;
            return { y: y, m: m, d: d };
        }

        function parseDisplayDate(text) {
            var trimmed = (text || '').trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(trimmed)) return parseIsoDate(trimmed);
            var match = trimmed.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/);
            if (!match) return null;
            var d = parseInt(match[1], 10);
            var m = parseInt(match[2], 10);
            var y = parseInt(match[3], 10);
            var dt = new Date(y, m - 1, d);
            if (dt.getFullYear() !== y || dt.getMonth() !== m - 1 || dt.getDate() !== d) return null;
            return { y: y, m: m, d: d };
        }

        function formatDisplay(iso) {
            var p = parseIsoDate(iso);
            return p ? pad2(p.d) + '/' + pad2(p.m) + '/' + p.y : '';
        }

        function closeActivePopover() {
            if (openPopover) {
                openPopover.classList.remove('is-open');
                openPopover = null;
            }
        }

        document.addEventListener('click', function (e) {
            if (openPopover && !openPopover.closest('.arsip-date-wrapper').contains(e.target)) {
                closeActivePopover();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeActivePopover();
        });

        dateInputs.forEach(function (nativeInput) {
            if (nativeInput.dataset.dpReady === '1') return;
            nativeInput.dataset.dpReady = '1';

            var isSm = nativeInput.classList.contains('form-control-sm');
            var wrapper = document.createElement('div');
            wrapper.className = 'arsip-date-wrapper';
            nativeInput.parentNode.insertBefore(wrapper, nativeInput);
            wrapper.appendChild(nativeInput);

            nativeInput.classList.add('arsip-date-native-hidden');
            nativeInput.tabIndex = -1;
            nativeInput.setAttribute('aria-hidden', 'true');

            var group = document.createElement('div');
            group.className = 'input-group' + (isSm ? ' input-group-sm' : '');

            var displayInput = document.createElement('input');
            displayInput.type = 'text';
            displayInput.className = 'form-control bg-white' + (nativeInput.classList.contains('is-invalid') ? ' is-invalid' : '');
            displayInput.placeholder = 'dd/mm/yyyy';
            displayInput.autocomplete = 'off';
            displayInput.value = formatDisplay(nativeInput.value);
            if (nativeInput.required) displayInput.required = true;
            if (nativeInput.id) {
                var lbl = document.querySelector('label[for="' + nativeInput.id + '"]');
                if (lbl) lbl.setAttribute('for', nativeInput.id + '_display');
                displayInput.id = nativeInput.id + '_display';
            }

            var triggerBtn = document.createElement('button');
            triggerBtn.type = 'button';
            triggerBtn.className = 'btn btn-outline-secondary';
            triggerBtn.setAttribute('aria-label', 'Buka kalender tanggal');
            triggerBtn.innerHTML = '<i class="bi bi-calendar3"></i>';

            group.appendChild(displayInput);
            group.appendChild(triggerBtn);
            wrapper.appendChild(group);

            var popover = document.createElement('div');
            popover.className = 'arsip-datepicker-popover';
            popover.setAttribute('role', 'dialog');
            popover.setAttribute('aria-label', 'Pilih Tanggal');
            wrapper.appendChild(popover);

            var initial = parseIsoDate(nativeInput.value);
            var nowDate = new Date();
            var viewYear = initial ? initial.y : nowDate.getFullYear();
            var viewMonth = initial ? initial.m : (nowDate.getMonth() + 1);

            function setDate(iso) {
                nativeInput.value = iso;
                displayInput.value = formatDisplay(iso);
                nativeInput.dispatchEvent(new Event('change', { bubbles: true }));
            }

            function renderCalendar() {
                popover.innerHTML = '';

                var header = document.createElement('div');
                header.className = 'arsip-dp-header';

                var prevBtn = document.createElement('button');
                prevBtn.type = 'button';
                prevBtn.className = 'btn btn-light border arsip-dp-nav-btn';
                prevBtn.setAttribute('aria-label', 'Bulan sebelumnya');
                prevBtn.innerHTML = '<i class="bi bi-chevron-left"></i>';
                prevBtn.addEventListener('click', function () {
                    viewMonth -= 1;
                    if (viewMonth < 1) {
                        viewMonth = 12;
                        viewYear -= 1;
                    }
                    renderCalendar();
                });

                var monthSelect = document.createElement('select');
                monthSelect.className = 'form-select arsip-dp-month-select';
                monthSelect.setAttribute('aria-label', 'Pilih Bulan');
                monthNames.forEach(function (name, idx) {
                    var opt = document.createElement('option');
                    opt.value = String(idx + 1);
                    opt.textContent = name;
                    if (idx + 1 === viewMonth) opt.selected = true;
                    monthSelect.appendChild(opt);
                });
                monthSelect.addEventListener('change', function () {
                    viewMonth = parseInt(monthSelect.value, 10);
                    renderCalendar();
                });

                var yearInput = document.createElement('input');
                yearInput.type = 'number';
                yearInput.min = '1990';
                yearInput.max = '2100';
                yearInput.className = 'form-control arsip-dp-year-input';
                yearInput.setAttribute('aria-label', 'Tahun');
                yearInput.value = String(viewYear);
                yearInput.addEventListener('change', function () {
                    var yr = parseInt(yearInput.value, 10);
                    if (!Number.isNaN(yr) && yr >= 1900 && yr <= 2100) {
                        viewYear = yr;
                        renderCalendar();
                    }
                });

                var nextBtn = document.createElement('button');
                nextBtn.type = 'button';
                nextBtn.className = 'btn btn-light border arsip-dp-nav-btn';
                nextBtn.setAttribute('aria-label', 'Bulan berikutnya');
                nextBtn.innerHTML = '<i class="bi bi-chevron-right"></i>';
                nextBtn.addEventListener('click', function () {
                    viewMonth += 1;
                    if (viewMonth > 12) {
                        viewMonth = 1;
                        viewYear += 1;
                    }
                    renderCalendar();
                });

                header.appendChild(prevBtn);
                header.appendChild(monthSelect);
                header.appendChild(yearInput);
                header.appendChild(nextBtn);
                popover.appendChild(header);

                var weekdays = document.createElement('div');
                weekdays.className = 'arsip-dp-weekdays';
                dayNames.forEach(function (dn) {
                    var span = document.createElement('span');
                    span.textContent = dn;
                    weekdays.appendChild(span);
                });
                popover.appendChild(weekdays);

                var daysGrid = document.createElement('div');
                daysGrid.className = 'arsip-dp-days';

                var firstDayOfWeek = new Date(viewYear, viewMonth - 1, 1).getDay();
                var daysInMonth = new Date(viewYear, viewMonth, 0).getDate();
                var prevMonthDays = new Date(viewYear, viewMonth - 1, 0).getDate();

                var selected = parseIsoDate(nativeInput.value);
                var today = new Date();
                var todayIso = today.getFullYear() + '-' + pad2(today.getMonth() + 1) + '-' + pad2(today.getDate());

                for (var i = firstDayOfWeek - 1; i >= 0; i--) {
                    var prevDayNum = prevMonthDays - i;
                    var pm = viewMonth - 1 < 1 ? 12 : viewMonth - 1;
                    var py = viewMonth - 1 < 1 ? viewYear - 1 : viewYear;
                    daysGrid.appendChild(createDayCell(py, pm, prevDayNum, true, selected, todayIso));
                }

                for (var d = 1; d <= daysInMonth; d++) {
                    daysGrid.appendChild(createDayCell(viewYear, viewMonth, d, false, selected, todayIso));
                }

                var totalRendered = firstDayOfWeek + daysInMonth;
                var trailing = (7 - (totalRendered % 7)) % 7;
                for (var t = 1; t <= trailing; t++) {
                    var nm = viewMonth + 1 > 12 ? 1 : viewMonth + 1;
                    var ny = viewMonth + 1 > 12 ? viewYear + 1 : viewYear;
                    daysGrid.appendChild(createDayCell(ny, nm, t, true, selected, todayIso));
                }

                popover.appendChild(daysGrid);

                var footer = document.createElement('div');
                footer.className = 'arsip-dp-footer';

                var clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'btn btn-sm btn-outline-secondary';
                clearBtn.textContent = nativeInput.required ? 'Tutup' : 'Kosongkan';
                clearBtn.addEventListener('click', function () {
                    if (!nativeInput.required) {
                        setDate('');
                    }
                    closeActivePopover();
                });

                var todayBtn = document.createElement('button');
                todayBtn.type = 'button';
                todayBtn.className = 'btn btn-sm btn-primary';
                todayBtn.textContent = 'Hari Ini';
                todayBtn.addEventListener('click', function () {
                    var n = new Date();
                    viewYear = n.getFullYear();
                    viewMonth = n.getMonth() + 1;
                    setDate(viewYear + '-' + pad2(viewMonth) + '-' + pad2(n.getDate()));
                    closeActivePopover();
                });

                footer.appendChild(clearBtn);
                footer.appendChild(todayBtn);
                popover.appendChild(footer);
            }

            function createDayCell(y, m, d, outside, selected, todayIso) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'arsip-dp-day';
                var iso = y + '-' + pad2(m) + '-' + pad2(d);
                if (outside) btn.classList.add('is-outside');
                if (iso === todayIso) btn.classList.add('is-today');
                if (selected && selected.y === y && selected.m === m && selected.d === d) {
                    btn.classList.add('is-selected');
                }
                btn.textContent = String(d);
                btn.addEventListener('click', function () {
                    viewYear = y;
                    viewMonth = m;
                    setDate(iso);
                    closeActivePopover();
                });
                return btn;
            }

            function togglePopover() {
                if (openPopover === popover) {
                    closeActivePopover();
                    return;
                }
                closeActivePopover();
                var cur = parseIsoDate(nativeInput.value);
                if (cur) {
                    viewYear = cur.y;
                    viewMonth = cur.m;
                }
                renderCalendar();
                popover.classList.remove('is-align-right');
                popover.classList.add('is-open');
                var rect = popover.getBoundingClientRect();
                if (rect.right > window.innerWidth - 12) {
                    popover.classList.add('is-align-right');
                }
                openPopover = popover;
            }

            triggerBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                togglePopover();
            });

            displayInput.addEventListener('click', function (e) {
                e.stopPropagation();
                if (openPopover !== popover) {
                    togglePopover();
                }
            });

            displayInput.addEventListener('focus', function () {
                if (openPopover !== popover) {
                    togglePopover();
                }
            });

            displayInput.addEventListener('change', function () {
                var parsed = parseDisplayDate(displayInput.value);
                if (parsed) {
                    viewYear = parsed.y;
                    viewMonth = parsed.m;
                    setDate(parsed.y + '-' + pad2(parsed.m) + '-' + pad2(parsed.d));
                } else if (!displayInput.value.trim() && !nativeInput.required) {
                    setDate('');
                } else {
                    displayInput.value = formatDisplay(nativeInput.value);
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
