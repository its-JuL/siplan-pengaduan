/* SIPLAN – interaksi kecil di sisi klien (tanpa dependensi selain Bootstrap) */
(function () {
    'use strict';

    // Toggle sidebar pada layar kecil
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-sidebar-toggle]')) {
            document.body.classList.toggle('sidebar-open');
        } else if (e.target.closest('.sidebar-backdrop')) {
            document.body.classList.remove('sidebar-open');
        }
    });

    // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Pesan?">
    document.addEventListener('submit', function (e) {
        var form = e.target;
        var msg = form.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) {
            e.preventDefault();
            return;
        }
        // Cegah submit ganda
        var btn = form.querySelector('[type="submit"][data-loading]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + btn.getAttribute('data-loading');
        }
    });

    // Filter otomatis saat select diubah: <select data-autosubmit>
    document.querySelectorAll('select[data-autosubmit]').forEach(function (el) {
        el.addEventListener('change', function () { el.form.submit(); });
    });

    // Penghitung karakter: <textarea data-counter="#id-target" maxlength="...">
    document.querySelectorAll('[data-counter]').forEach(function (el) {
        var target = document.querySelector(el.getAttribute('data-counter'));
        var max = el.getAttribute('maxlength');
        var update = function () { if (target) target.textContent = el.value.length + (max ? ' / ' + max : ''); };
        el.addEventListener('input', update);
        update();
    });

    // Isi otomatis akun demo di halaman login
    document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var email = document.getElementById('email');
            var pass = document.getElementById('password');
            if (email && pass) {
                email.value = btn.getAttribute('data-demo-email');
                pass.value = 'password';
                pass.focus();
            }
        });
    });

    // Form status petugas: catatan wajib bila memilih "Ditolak" atau tanpa perubahan status
    var statusForm = document.getElementById('status-form');
    if (statusForm) {
        var note = statusForm.querySelector('textarea[name="note"]');
        var hint = document.getElementById('note-hint');
        var sync = function () {
            var checked = statusForm.querySelector('input[name="status"]:checked');
            var val = checked ? checked.value : '';
            var required = val === '' || val === 'ditolak';
            note.required = required;
            if (hint) {
                hint.textContent = val === 'ditolak'
                    ? 'Wajib: tuliskan alasan penolakan agar pelapor mengetahuinya.'
                    : (val === '' ? 'Wajib: tuliskan catatan tindak lanjut.' : 'Opsional, namun disarankan untuk menjelaskan perubahan status.');
            }
        };
        statusForm.querySelectorAll('input[name="status"]').forEach(function (r) { r.addEventListener('change', sync); });
        sync();
    }
})();
