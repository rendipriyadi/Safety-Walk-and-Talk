<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1" />
    <meta name="description" content="Siemens Safety Walk and Talk - Sistem Pelaporan Masalah Safety dan 5S" />
    <meta name="theme-color" content="#009999" />
    <title>@yield('title', 'Safety Walk and Talk')</title>
    
    <!-- Preload Critical Assets -->
    <link rel="preload" href="{{ asset('css/siemens-font.css') }}" as="style">
    <link rel="preload" href="{{ asset('css/styles.css') }}" as="style">
    
    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}?v={{ time() }}" rel="stylesheet" />
    <link href="{{ asset('css/siemens-font.css') }}?v={{ time() }}" rel="stylesheet" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v={{ time() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-light" style="padding: 0.75rem; background-color: #009999;">
        <!-- Mobile Sidebar Toggle -->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!" aria-label="Toggle Sidebar">
            <i class="fas fa-bars" style="color: white; font-size: 1.2rem;"></i>
        </button>
        <a class="navbar-brand ps-3 d-flex align-items-center" href="{{ url('dashboard') }}" style="font-size: 1.5rem; color: white;">
            <img src="{{ asset('images/logo.png') }}" alt="Siemens Logo" style="height:38px; margin-right:12px; filter: brightness(0) invert(1);">
            Safety Walk and Talk
        </a>
    </nav>

    <!-- Sidebar and Main Content -->
    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav flex-column">
                        <a class="nav-link py-3" href="{{ url('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt fa-lg"></i></div>
                            <span style="font-size: 1.1rem;">Dashboard</span>
                        </a>
                        <a class="nav-link py-3" href="{{ url('laporan') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt fa-lg"></i></div>
                            <span style="font-size: 1.1rem;">Laporan</span>
                        </a>
                        <a class="nav-link py-3" href="{{ url('sejarah') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-history fa-lg"></i></div>
                            <span style="font-size: 1.1rem;">Riwayat</span>
                        </a>
                    </div>
                </div>
                <!-- Mobile close button (visible only on small screens) -->
                <div class="d-block d-md-none text-center mt-3 mb-2">
                    <button class="btn btn-light btn-sm" id="sidebarClose">
                        <i class="fas fa-times"></i> Tutup Menu
                    </button>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main>
                @yield('content')
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">SPS</div>
                        <div class="text-muted">Siemens</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1080">
        <div id="mainToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <span id="mainToastIcon" class="me-2"></span>
                    <span id="mainToastBody"></span>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <!-- End Toast Container -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <!-- Script JS dengan version parameter untuk mencegah caching -->
    <script src="{{ asset('js/scripts.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/area-station.js') }}?v={{ time() }}_{{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('js/filter-area-station.js') }}?v={{ time() }}_{{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('js/filters.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/toast-init.js') }}?v={{ time() }}"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/datatables-init.js') }}?v={{ time() }}_{{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('js/filter-icon.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/delete-handler.js') }}"></script>
    <script src="{{ asset('js/modal-handlers.js') }}?v={{ time() }}_{{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('js/sejarah-events.js') }}?v={{ time() }}_{{ rand(1000, 9999) }}"></script>
    
    <script>
    // Fix untuk masalah modal
    document.addEventListener('DOMContentLoaded', function() {
        $(document).on('hidden.bs.modal', '.modal', function() {
            // Periksa jika tidak ada modal yang masih terlihat
            if ($('.modal:visible').length === 0) {
                // Hapus semua backdrop
                $('.modal-backdrop').remove();
                // Hapus class modal-open dari body
                $('body').removeClass('modal-open');
                $('body').css('padding-right', '');
            }
        });
    });
    </script>

    @stack('scripts')
</body>
</html>