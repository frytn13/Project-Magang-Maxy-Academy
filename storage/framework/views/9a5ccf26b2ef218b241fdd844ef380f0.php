<head>
    <meta charset="utf-8">
    <title>Sistem Manajemen Event & Konsumsi</title>

    
    <link href="<?php echo e(asset('assets/css/nucleo-icons.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/nucleo-svg.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/soft-ui-dashboard.css?v=1.0.3')); ?>" rel="stylesheet">

    <!-- Font Awesome (buat <i class="fas fa-..."> di sidebar) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .flying {
            animation: fly 2s ease-in-out infinite;
        }

        @keyframes fly {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-3px) rotate(1deg);
            }

            50% {
                transform: translateY(-6px) rotate(0deg);
            }

            75% {
                transform: translateY(-3px) rotate(-1deg);
            }
        }

        .active-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4) !important;
        }

        .active-icon i {
            color: white !important;
        }

        .icon:hover {
            transform: scale(1.1) rotate(5deg);
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }

        .icon:hover i {
            color: #667eea !important;
        }

        .nav-link:hover .nav-link-text {
            color: #667eea !important;
            transform: translateX(5px);
            transition: all 0.3s ease;
        }
    </style>
</head>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>

        <a class="align-items-center d-flex m-0 navbar-brand text-wrap" href="<?php echo e(url('dashboard')); ?>">
            <img src="<?php echo e(asset('assets/img/logo-event-konsumsi.png')); ?>" class="navbar-brand-img h-100" alt="logo">
            <span class="ms-3 font-weight-bold">EVENT & KONSUMSI</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(url('dashboard')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('dashboard') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-tachometer-alt text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Data Master</h6>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('events*') ? 'active' : ''); ?>" href="<?php echo e(route('events.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('events*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-calendar-alt text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Event</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('peserta*') ? 'active' : ''); ?>" href="<?php echo e(route('peserta.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('peserta*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-users text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Peserta</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('user-management*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('user-management.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('user-management*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-user-shield text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">User Management</span>
                </a>
            </li>

            
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Absensi & Kehadiran</h6>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('absensi-kehadiran*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('absensi-kehadiran.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('absensi-kehadiran*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-clipboard-check text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Absensi Kehadiran</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('rekapan-absensi.*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('rekapan-absensi.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->routeIs('rekapan-absensi.*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-chart-line text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Rekapan Absensi</span>
                </a>
            </li>

            
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Antrian & Konsumsi</h6>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('sesi-makanan') ? 'active' : ''); ?>"
                    href="<?php echo e(route('sesi-makanan.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('sesi-makanan') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-clock text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sesi Makanan</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('antrian-makanan') ? 'active' : ''); ?>"
                    href="<?php echo e(route('antrian-makanan')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(Request::is('antrian-makanan') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-utensils text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Antrian Makanan</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->is('layar-antrian') ? 'active' : ''); ?>"
                    href="<?php echo e(route('layar-antrian.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->is('layar-antrian') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-tv text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Layar Antrian</span>
                </a>
            </li>

            
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Laporan</h6>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('laporan-absensi.*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('laporan-absensi.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->routeIs('laporan-absensi.*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-file-alt text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Laporan Absensi</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('laporan-konsumsi.*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('laporan-konsumsi.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->routeIs('laporan-konsumsi.*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-chart-bar text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Laporan Konsumsi</span>
                </a>
            </li>

            
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Pengaturan</h6>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('user-profile') ? 'active' : ''); ?>"
                    href="<?php echo e(route('user-profile')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->routeIs('user-profile') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-user text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">User Profil</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('pengaturan-sistem.*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('pengaturan-sistem.index')); ?>">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center <?php echo e(request()->routeIs('pengaturan-sistem.*') ? 'active-icon flying' : ''); ?>">
                        <i class="fas fa-cog text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Pengaturan Sistem</span>
                </a>
            </li>

            
            <li class="nav-link mb-0 mt-3">
                <a href="https://www.creative-tim.com/product/soft-ui-dashboard-pro-laravel"
                    class="btn btn-primary btn-md active px-5 text-white" target="_blank" role="button"
                    aria-pressed="true">
                    Upgrade to PRO
                </a>
            </li>
        </ul>
    </div>

    <div class="sidenav-footer mx-3 ">
        <div class="card card-background shadow-none card-background-mask-secondary" id="sidenavCard">
            <div class="full-background"
                style="background-image: url('<?php echo e(asset('assets/img/curved-images/white-curved.jpeg')); ?>')"></div>
            <div class="card-body text-start p-3 w-100">
                <div
                    class="icon icon-shape icon-sm bg-white shadow text-center mb-3 d-flex align-items-center justify-content-center border-radius-md">
                    <i class="fas fa-utensils text-dark text-gradient text-lg top-0" aria-hidden="true"
                        id="sidenavCardIcon"></i>
                </div>
                <div class="docs-info">
                    <h6 class="text-white up mb-0">Butuh Bantuan?</h6>
                    <p class="text-xs font-weight-bold">Silakan cek dokumentasi kami</p>
                    <a href="/documentation/getting-started/overview.html" target="_blank"
                        class="btn btn-white btn-sm w-100 mb-0">Dokumentasi</a>
                </div>
            </div>
        </div>
    </div>
</aside>
<?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/layouts/navbars/auth/sidebar.blade.php ENDPATH**/ ?>