/* SIAM Kehadiran Siswa - JavaScript sederhana (tanpa jQuery) */
(function () {
    'use strict';

    var SIAM = window.SIAM = {};

    /* ---------- Sidebar (mobile) ---------- */
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-sidebar-open]')) document.body.classList.add('sidebar-open');
        if (e.target.closest('[data-sidebar-close]')) document.body.classList.remove('sidebar-open');
    });

    /* ---------- Modal Tambah / Ubah ---------- */
    function bukaModal(modal, mode, record) {
        var form = modal.querySelector('[data-crud-form]');
        var judul = modal.querySelector('[data-modal-title]');
        var spoof = form.querySelector('input[name="_method"]');

        if (mode === 'edit' && record) {
            form.reset();
            Object.keys(record).forEach(function (key) {
                var el = form.querySelector('[name="' + key + '"]');
                if (el && el.type !== 'hidden') el.value = record[key];
            });
            form.action = form.dataset.updateUrl.replace('__ID__', record.id);
            spoof.value = 'PUT';
            form.querySelector('input[name="_id"]').value = record.id;
            judul.textContent = form.dataset.titleEdit;
        } else {
            if (mode !== 'reopen') form.reset();
            form.action = form.dataset.storeUrl;
            spoof.value = 'POST';
            form.querySelector('input[name="_id"]').value = '';
            judul.textContent = form.dataset.titleAdd;
        }
        form.querySelector('input[name="_mode"]').value = mode === 'edit' ? 'edit' : 'tambah';

        modal.hidden = false;
        var first = form.querySelector('input.input:not([type=hidden])');
        if (first) setTimeout(function () { first.focus(); }, 30);
    }

    function tutupModal(modal) { modal.hidden = true; }

    document.addEventListener('click', function (e) {
        var pembuka = e.target.closest('[data-modal-open]');
        if (pembuka) {
            var modal = document.getElementById(pembuka.dataset.modalOpen);
            var record = pembuka.dataset.record ? JSON.parse(pembuka.dataset.record) : null;
            // bersihkan pesan error lama
            modal.querySelectorAll('.field-error').forEach(function (n) { n.remove(); });
            modal.querySelectorAll('.is-invalid').forEach(function (n) { n.classList.remove('is-invalid'); });
            bukaModal(modal, pembuka.dataset.mode, record);
            return;
        }
        if (e.target.closest('[data-modal-close]')) {
            tutupModal(e.target.closest('.modal'));
            return;
        }
        if (e.target.classList && e.target.classList.contains('modal')) tutupModal(e.target);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') document.querySelectorAll('.modal:not([hidden])').forEach(tutupModal);
    });

    // Buka kembali modal jika validasi server gagal
    document.querySelectorAll('.modal[data-reopen-mode]').forEach(function (modal) {
        var mode = modal.dataset.reopenMode;
        if (!mode) return;
        var form = modal.querySelector('[data-crud-form]');
        if (mode === 'edit' && modal.dataset.reopenId) {
            form.action = form.dataset.updateUrl.replace('__ID__', modal.dataset.reopenId);
            form.querySelector('input[name="_method"]').value = 'PUT';
            form.querySelector('input[name="_id"]').value = modal.dataset.reopenId;
            form.querySelector('input[name="_mode"]').value = 'edit';
            modal.querySelector('[data-modal-title]').textContent = form.dataset.titleEdit;
            modal.hidden = false;
        } else {
            bukaModal(modal, 'reopen');
        }
    });

    /* ---------- Konfirmasi hapus ---------- */
    document.addEventListener('submit', function (e) {
        var pesan = e.target.dataset && e.target.dataset.confirm;
        if (pesan && !window.confirm(pesan)) e.preventDefault();
    });

    /* ---------- Pencarian tabel ---------- */
    document.querySelectorAll('[data-table-filter]').forEach(function (input) {
        var tabel = document.getElementById(input.dataset.tableFilter);
        if (!tabel) return;
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var ada = 0;
            tabel.querySelectorAll('tbody tr:not(.no-match)').forEach(function (tr) {
                var cocok = tr.textContent.toLowerCase().indexOf(q) !== -1;
                tr.hidden = !cocok;
                if (cocok) ada++;
            });
            var kosong = tabel.querySelector('.no-match');
            if (kosong) kosong.hidden = ada !== 0;
        });
    });

    /* ---------- Filter otomatis ---------- */
    document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
        el.addEventListener('change', function () { el.form.submit(); });
    });

    /* ---------- Cetak & salin ke Excel ---------- */
    document.querySelectorAll('[data-print]').forEach(function (btn) {
        btn.addEventListener('click', function () { window.print(); });
    });

    document.querySelectorAll('[data-copy-table]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tabel = document.getElementById(btn.dataset.copyTable);
            var baris = [];
            tabel.querySelectorAll('tr').forEach(function (tr) {
                if (tr.hasAttribute('data-skip-copy')) return;
                var sel = [];
                tr.querySelectorAll('th,td').forEach(function (c) {
                    sel.push(c.textContent.replace(/\s+/g, ' ').trim());
                });
                baris.push(sel.join('\t'));
            });
            var teks = baris.join('\n');
            var label = btn.innerHTML;

            function selesai(ok) {
                btn.lastChild.textContent = ok ? ' Tersalin!' : ' Gagal menyalin';
                setTimeout(function () { btn.innerHTML = label; }, 1800);
            }
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(function () { selesai(true); }, function () { selesai(false); });
            } else {
                var ta = document.createElement('textarea');
                ta.value = teks; document.body.appendChild(ta); ta.select();
                var ok = false;
                try { ok = document.execCommand('copy'); } catch (err) {}
                document.body.removeChild(ta);
                selesai(ok);
            }
        });
    });

    /* ---------- Notifikasi otomatis hilang ---------- */
    document.querySelectorAll('[data-autohide]').forEach(function (el) {
        setTimeout(function () { el.style.display = 'none'; }, 5000);
    });

    /* ---------- Grafik (Chart.js) ---------- */
    var WARNA = ['#22a96e', '#4285dd', '#f5a452', '#ee6f78']; // hadir, izin, sakit, alpa
    var NAMA = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

    SIAM.barChart = function (id, label, data) {
        if (!window.Chart) return;
        var maks = Math.max.apply(null, data.concat([3]));
        new Chart(document.getElementById(id), {
            type: 'bar',
            data: { labels: label, datasets: [{ label: 'Hadir', data: data, backgroundColor: '#4285dd', borderRadius: 6, maxBarThickness: 36 }] },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, suggestedMax: maks, ticks: { precision: 0, stepSize: 1, color: '#6b7a90' }, grid: { color: '#e7ecf4' }, border: { display: false } },
                    x: { grid: { display: false }, ticks: { color: '#6b7a90' } }
                }
            }
        });
    };

    SIAM.donutChart = function (id, data) {
        if (!window.Chart) return;
        var total = data.reduce(function (a, b) { return a + b; }, 0);
        new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: {
                labels: NAMA,
                datasets: [{ data: total ? data : [1], backgroundColor: total ? WARNA : ['#e7ecf4'], borderWidth: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14, color: '#6b7a90',
                            generateLabels: function () {
                                return NAMA.map(function (n, i) {
                                    return { text: n, fillStyle: WARNA[i], strokeStyle: WARNA[i], pointStyle: 'circle', hidden: false, index: i };
                                });
                            }
                        }
                    },
                    tooltip: { enabled: total > 0 }
                }
            }
        });
    };
})();
