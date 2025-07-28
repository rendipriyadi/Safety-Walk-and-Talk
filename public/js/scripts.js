document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const layoutSidenav = document.getElementById('layoutSidenav');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidenavNav = document.getElementById('layoutSidenav_nav');
    const body = document.body;

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {
            e.preventDefault();
            body.classList.toggle('sb-sidenav-toggled');
            sidenavNav.classList.toggle('sb-sidenav-toggled');

            // Save state to localStorage
            localStorage.setItem('sb|sidebar-toggle', body.classList.contains('sb-sidenav-toggled'));
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function (e) {
            e.preventDefault();
            body.classList.remove('sb-sidenav-toggled');
            sidenavNav.classList.remove('sb-sidenav-toggled');

            // Save state to localStorage
            localStorage.setItem('sb|sidebar-toggle', 'false');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (e) {
        const windowWidth = window.innerWidth;
        if (
            windowWidth < 768 &&
            body.classList.contains('sb-sidenav-toggled') &&
            !sidenavNav.contains(e.target) &&
            !sidebarToggle.contains(e.target)
        ) {
            body.classList.remove('sb-sidenav-toggled');
            sidenavNav.classList.remove('sb-sidenav-toggled');
        }
    });

    // Update datetime every second
    function updateDateTime() {
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };

        const now = new Date();
        const dateTimeString = now.toLocaleDateString('id-ID', options)
            .replace(/\./g, ':')  // Ganti titik dengan titik dua untuk format waktu
            .replace('pukul', ''); // Hapus kata "pukul" dari output
        document.querySelector('.datetime').textContent = dateTimeString;
    }

    // Update immediately and then every second
    if (document.querySelector('.datetime')) {
        updateDateTime();
        setInterval(updateDateTime, 1000);
    }

    var modalFoto = document.getElementById('modalFotoFull');
    var imgPreview = document.getElementById('imgPreviewFull');
    document.querySelectorAll('img[data-bs-toggle="modal"][data-bs-target="#modalFotoFull"]').forEach(function (img) {
        img.addEventListener('click', function () {
            var src = this.getAttribute('data-img-src');
            imgPreview.src = src;
        });
    });
    // Bersihkan src saat modal ditutup (opsional)
    if (modalFoto) {
        modalFoto.addEventListener('hidden.bs.modal', function () {
            imgPreview.src = '';
        });
    }

    // Perbaikan untuk dropdown panjang di mobile
    const kategoriSelects = document.querySelectorAll('select#kategori_masalah, select#kategori');
    if (kategoriSelects.length) {
        kategoriSelects.forEach(select => {
            select.addEventListener('change', function () {
                // Auto-scroll untuk memastikan opsi yang dipilih terlihat
                if (window.innerWidth < 576) {
                    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    }
});