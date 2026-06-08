$(document).ready(function () {
    // DataTables
    if ($('.datatable').length) {
        $('.datatable').each(function () {
            const isFilesTable = $(this).hasClass('table-files');
            $(this).DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
                },
                pageLength: 10,
                order: [[0, 'asc']],
                autoWidth: false,
                scrollX: isFilesTable,
                columnDefs: isFilesTable ? [
                    { targets: 0, width: '40px' },
                    { targets: 2, width: '80px' },
                    { targets: 3, width: '64px' },
                    { targets: 5, width: '140px' },
                    { targets: 6, width: '80px', orderable: false }
                ] : []
            });
        });
    }

    // Sidebar toggle
    $('#sidebarToggle').on('click', function () {
        $('#sidebar').toggleClass('show');
    });

    // Upload zone
    const uploadZone = document.getElementById('uploadZone');
    const fileInput  = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');
    const fileName   = document.getElementById('fileName');
    const btnUpload  = document.getElementById('btnUpload');

    if (uploadZone && fileInput) {
        uploadZone.addEventListener('click', () => fileInput.click());

        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => {
            uploadZone.classList.remove('dragover');
        });

        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                showFilePreview(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', function () {
            if (this.files.length) showFilePreview(this.files[0]);
        });

        document.getElementById('removeFile')?.addEventListener('click', function () {
            fileInput.value = '';
            filePreview.classList.add('d-none');
            btnUpload.disabled = true;
        });
    }

    function showFilePreview(file) {
        fileName.textContent = file.name + ' (' + formatSize(file.size) + ')';
        filePreview.classList.remove('d-none');
        btnUpload.disabled = false;
    }

    function formatSize(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return bytes + ' B';
    }

    // SweetAlert confirmations
    $('#encryptForm')?.on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Enkripsi File?',
            text: 'File akan dienkripsi menggunakan AES-128-CTR. Key dan IV akan di-generate otomatis.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3B5BDB',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Enkripsi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('#decryptForm')?.on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Dekripsi File?',
            text: 'File terenkripsi akan didekripsi dan siap di-download.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#F59E0B',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Dekripsi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('.reset-password-form').on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Reset Password?',
            text: 'Password user akan diganti dengan yang baru.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#F59E0B',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('#changePasswordForm')?.on('submit', function (e) {
        e.preventDefault();
        const form = this;
        const newPwd = form.querySelector('[name="new_password"]').value;
        const confirmPwd = form.querySelector('[name="confirm_password"]').value;
        if (newPwd !== confirmPwd) {
            Swal.fire('Error', 'Konfirmasi password tidak cocok.', 'error');
            return;
        }
        Swal.fire({
            title: 'Ganti Password?',
            text: 'Password akun Anda akan diperbarui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3B5BDB',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('.delete-user-form').on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus User?',
            text: 'Akun user akan dihapus permanen dari sistem.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('.delete-form').on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus File?',
            text: 'File akan dihapus permanen dari server.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    $('#runTestForm')?.on('submit', function (e) {
        e.preventDefault();
        const form = this;
        const count = form.querySelectorAll('.file-pick-checkbox:checked').length;
        if (count === 0) {
            Swal.fire('Perhatian', 'Pilih minimal 1 file untuk pengujian.', 'warning');
            return;
        }
        Swal.fire({
            title: 'Jalankan Pengujian?',
            text: count + ' file terpilih akan diuji enkripsi & dekripsi AES-128-CTR.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3B5BDB',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Jalankan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Pengujian sedang berjalan',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                form.submit();
            }
        });
    });
});
