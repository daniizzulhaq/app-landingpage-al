/* Periksa batas PHP sebelum kirim agar isian formulir tetap terbuka. */
(function () {
    'use strict';

    const limits = JSON.parse(document.body.dataset.uploadLimits || '{}');
    const encoder = new TextEncoder();
    const megabytes = bytes => (bytes / 1048576).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' MB';

    document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(function (form) {
        const notice = document.createElement('p');
        notice.className = 'form-text mb-3';
        notice.dataset.uploadSummary = '';
        const descriptions = [];
        if (limits.postBytes > 0) descriptions.push(megabytes(limits.postBytes) + ' total per kiriman');
        if (limits.fileBytes > 0) descriptions.push(megabytes(limits.fileBytes) + ' per berkas');
        if (Number.isFinite(limits.maxFiles)) descriptions.push(limits.maxFiles + ' berkas sekaligus');
        notice.textContent = 'Batas unggahan hosting: ' + descriptions.join(', ') + '. Batas pada masing-masing kolom tetap berlaku.';

        const warning = document.createElement('div');
        warning.className = 'alert alert-danger d-none';
        warning.dataset.uploadWarning = '';
        warning.setAttribute('role', 'alert');
        warning.setAttribute('tabindex', '-1');
        form.prepend(notice, warning);

        function check() {
            const files = [];
            let bytes = 2048;
            const data = new FormData(form);
            data.forEach(function (value, name) {
                // Cadangan untuk header dan pembatas multipart, tanpa membaca isi berkas.
                bytes += encoder.encode(name).length + 512;
                if (value instanceof File) {
                    if (value.name !== '') {
                        files.push(value);
                        bytes += value.size + encoder.encode(value.name).length;
                    }
                } else {
                    bytes += encoder.encode(value).length;
                }
            });

            let message = '';
            if (Number.isFinite(limits.maxFiles) && files.length > limits.maxFiles) {
                message = 'Anda memilih ' + files.length + ' berkas. Hosting hanya menerima ' + limits.maxFiles + ' berkas sekali kirim. Kurangi jumlah berkas, simpan, lalu tambahkan sisanya melalui Ubah.';
            } else {
                const oversized = files.find(file => limits.fileBytes > 0 && file.size > limits.fileBytes);
                if (oversized) {
                    message = 'Berkas "' + oversized.name + '" berukuran ' + megabytes(oversized.size) + ', melebihi batas hosting ' + megabytes(limits.fileBytes) + ' per berkas. Pilih berkas yang lebih kecil.';
                } else if (limits.postBytes > 0 && bytes > limits.postBytes) {
                    message = 'Perkiraan ukuran total kiriman ' + megabytes(bytes) + ' mendekati atau melebihi batas hosting ' + megabytes(limits.postBytes) + '. Kurangi jumlah atau ukuran berkas. Jika menyalin gambar ke isi berita, unggah melalui Galeri Foto.';
                }
            }
            warning.textContent = message ? message + ' Isian belum dikirim dan tetap ada di formulir.' : '';
            warning.classList.toggle('d-none', !message);
            return !message;
        }

        form.addEventListener('change', function (event) {
            if (event.target.matches('input[type="file"]')) check();
        });
        // Didaftarkan setelah sinkronisasi editor pada admin.js.
        form.addEventListener('submit', function (event) {
            if (check()) return;
            event.preventDefault();
            warning.focus({ preventScroll: true });
            warning.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, true);
    });
})();
