

<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <div class="d-flex align-items-center">
                                    <div class="icon icon-shape icon-lg bg-primary text-white rounded-circle me-3">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1 text-dark">Pengaturan Sistem</h4>
                                        <p class="text-muted mb-0">Kelola konfigurasi sistem, cache, backup, dan monitoring
                                            aplikasi</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm me-2" id="btnClearCache">
                                    <i class="fas fa-broom me-2"></i>Bersihkan Cache
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" id="btnBackupDb">
                                    <i class="fas fa-download me-2"></i>Backup Database
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mt-4">
            
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Pengaturan Aplikasi</h6>
                        <p class="text-xs text-secondary mb-0">Konfigurasi dasar aplikasi</p>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo e(route('pengaturan-sistem.update')); ?>">
                            <?php echo csrf_field(); ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-xs mb-1">Nama Aplikasi</label>
                                    <input type="text" name="app_name" class="form-control form-control-sm"
                                        value="<?php echo e(old('app_name', $settings['app_name'])); ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-xs mb-1">Versi Aplikasi</label>
                                    <input type="text" class="form-control form-control-sm"
                                        value="<?php echo e($settings['app_version']); ?>" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-xs mb-1">Timezone</label>
                                    <select name="timezone" class="form-control form-control-sm">
                                        <option value="Asia/Jakarta"
                                            <?php echo e($settings['timezone'] == 'Asia/Jakarta' ? 'selected' : ''); ?>>Asia/Jakarta
                                            (WIB)</option>
                                        <option value="Asia/Makassar"
                                            <?php echo e($settings['timezone'] == 'Asia/Makassar' ? 'selected' : ''); ?>>Asia/Makassar
                                            (WITA)</option>
                                        <option value="Asia/Jayapura"
                                            <?php echo e($settings['timezone'] == 'Asia/Jayapura' ? 'selected' : ''); ?>>Asia/Jayapura
                                            (WIT)</option>
                                        <option value="UTC" <?php echo e($settings['timezone'] == 'UTC' ? 'selected' : ''); ?>>UTC
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-xs mb-1">Bahasa</label>
                                    <select name="locale" class="form-control form-control-sm">
                                        <option value="id" <?php echo e($settings['locale'] == 'id' ? 'selected' : ''); ?>>Indonesia
                                        </option>
                                        <option value="en" <?php echo e($settings['locale'] == 'en' ? 'selected' : ''); ?>>English
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="maintenance_mode"
                                            id="maintenanceMode" <?php echo e($settings['maintenance_mode'] ? 'checked' : ''); ?>>
                                        <label class="form-check-label text-xs" for="maintenanceMode">
                                            Mode Maintenance
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="debug_mode" id="debugMode"
                                            <?php echo e($settings['debug_mode'] ? 'checked' : ''); ?>>
                                        <label class="form-check-label text-xs" for="debugMode">
                                            Debug Mode
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn bg-gradient-primary btn-sm">
                                    <i class="fas fa-save me-2"></i>Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Info Sistem</h6>
                        <p class="text-xs text-secondary mb-0">Spesifikasi server & aplikasi</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">PHP Version</span>
                                    <span class="badge bg-info text-white"><?php echo e($systemInfo['php_version']); ?></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Laravel Version</span>
                                    <span class="badge bg-success text-white"><?php echo e($systemInfo['laravel_version']); ?></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Server</span>
                                    <span
                                        class="badge bg-warning text-white"><?php echo e(Str::limit($systemInfo['server_software'], 15)); ?></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Database</span>
                                    <span
                                        class="badge bg-primary text-white"><?php echo e($systemInfo['database_connection']); ?></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Cache Driver</span>
                                    <span class="badge bg-danger text-white"><?php echo e($systemInfo['cache_driver']); ?></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="text-muted">Session Driver</span>
                                    <span class="badge bg-secondary text-white"><?php echo e($systemInfo['session_driver']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Informasi Storage</h6>
                        <p class="text-xs text-secondary mb-0">Kapasitas dan penggunaan disk</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-4">
                            <div class="col-4 text-center">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon icon-shape bg-success text-white rounded-circle mb-2 p-3">
                                        <i class="fas fa-hdd"></i>
                                    </div>
                                    <h5 class="mb-1 text-dark"><?php echo e($storageInfo['total_space']); ?></h5>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon icon-shape bg-info text-white rounded-circle mb-2 p-3">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h5 class="mb-1 text-dark"><?php echo e($storageInfo['used_space']); ?></h5>
                                    <small class="text-muted">Digunakan</small>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon icon-shape bg-warning text-white rounded-circle mb-2 p-3">
                                        <i class="fas fa-server"></i>
                                    </div>
                                    <h5 class="mb-1 text-dark"><?php echo e($storageInfo['free_space']); ?></h5>
                                    <small class="text-muted">Tersedia</small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="progress" style="height: 10px;" role="progressbar"
                                aria-valuenow="<?php echo e($storageInfo['usage_percentage']); ?>" aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar bg-primary"
                                    style="width: <?php echo e($storageInfo['usage_percentage']); ?>%"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <small class="text-muted">Penggunaan Storage</small>
                                <small class="text-muted"><?php echo e($storageInfo['usage_percentage']); ?>%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Log Sistem Terbaru</h6>
                        <p class="text-xs text-secondary mb-0">10 entri log terakhir</p>
                    </div>
                    <div class="card-body">
                        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div
                                class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom border-light">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-1">
                                        <span
                                            class="badge badge-sm
                                            <?php if($log['level'] == 'ERROR'): ?> bg-gradient-danger
                                            <?php elseif($log['level'] == 'WARNING'): ?> bg-gradient-warning
                                            <?php elseif($log['level'] == 'INFO'): ?> bg-gradient-info
                                            <?php else: ?> bg-gradient-secondary <?php endif; ?> me-2">
                                            <?php echo e($log['level']); ?>

                                        </span>
                                        <small class="text-xs text-secondary"><?php echo e($log['timestamp']); ?></small>
                                    </div>
                                    <p class="text-sm mb-0"><?php echo e(Str::limit($log['message'], 80)); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-info-circle text-secondary mb-2" style="font-size: 2rem;"></i>
                                <p class="text-sm text-secondary mb-0">Belum ada log sistem</p>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100"
                                onclick="alert('Fitur log lengkap akan segera hadir')">
                                <i class="fas fa-external-link-alt me-2"></i>Lihat Semua Log
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Tools & Utilities</h6>
                        <p class="text-xs text-secondary mb-0">Alat bantu untuk maintenance sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="card bg-gradient-primary text-white h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-broom fa-2x mb-3"></i>
                                        <h6 class="mb-2">Clear Cache</h6>
                                        <p class="text-xs mb-3 opacity-8">Bersihkan cache aplikasi, config, route, dan view
                                        </p>
                                        <button type="button" class="btn btn-outline-light btn-sm" id="btnClearCache2">
                                            <i class="fas fa-play me-1"></i>Jalankan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-gradient-success text-white h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-download fa-2x mb-3"></i>
                                        <h6 class="mb-2">Backup DB</h6>
                                        <p class="text-xs mb-3 opacity-8">Buat backup database dalam format SQL</p>
                                        <button type="button" class="btn btn-outline-light btn-sm" id="btnBackupDb2">
                                            <i class="fas fa-play me-1"></i>Jalankan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-gradient-warning text-white h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-sync fa-2x mb-3"></i>
                                        <h6 class="mb-2">Optimize</h6>
                                        <p class="text-xs mb-3 opacity-8">Optimalkan performa aplikasi</p>
                                        <button type="button" class="btn btn-outline-light btn-sm" id="btnOptimize">
                                            <i class="fas fa-play me-1"></i>Jalankan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-gradient-danger text-white h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chart-line fa-2x mb-3"></i>
                                        <h6 class="mb-2">System Info</h6>
                                        <p class="text-xs mb-3 opacity-8">Lihat detail informasi sistem</p>
                                        <button type="button" class="btn btn-outline-light btn-sm" id="btnSystemInfo">
                                            <i class="fas fa-eye me-1"></i>Lihat
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        $(document).ready(function() {
            // Clear Cache
            $('#btnClearCache, #btnClearCache2').on('click', function() {
                if (confirm('Apakah Anda yakin ingin membersihkan cache?')) {
                    $(this).prop('disabled', true).html(
                        '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');

                    $.post('<?php echo e(route('pengaturan-sistem.clear-cache')); ?>', {
                            _token: '<?php echo e(csrf_token()); ?>'
                        })
                        .done(function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                setTimeout(() => location.reload(), 1000);
                            } else {
                                toastr.error(response.message);
                            }
                        })
                        .fail(function() {
                            toastr.error('Terjadi kesalahan saat membersihkan cache');
                        })
                        .always(function() {
                            $('#btnClearCache, #btnClearCache2').prop('disabled', false).html(
                                '<i class="fas fa-broom me-2"></i>Bersihkan Cache');
                        });
                }
            });

            // Backup Database
            $('#btnBackupDb, #btnBackupDb2').on('click', function() {
                if (confirm('Apakah Anda yakin ingin membuat backup database?')) {
                    $(this).prop('disabled', true).html(
                        '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');

                    $.post('<?php echo e(route('pengaturan-sistem.backup-database')); ?>', {
                            _token: '<?php echo e(csrf_token()); ?>'
                        })
                        .done(function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                if (response.file) {
                                    // You can add download link here
                                    console.log('Backup file:', response.file);
                                }
                            } else {
                                toastr.error(response.message);
                            }
                        })
                        .fail(function() {
                            toastr.error('Terjadi kesalahan saat membuat backup');
                        })
                        .always(function() {
                            $('#btnBackupDb, #btnBackupDb2').prop('disabled', false).html(
                                '<i class="fas fa-download me-2"></i>Backup Database');
                        });
                }
            });

            // Optimize (placeholder)
            $('#btnOptimize').on('click', function() {
                toastr.info('Fitur optimize akan segera hadir');
            });

            // System Info (placeholder)
            $('#btnSystemInfo').on('click', function() {
                $('#systemInfoModal').modal('show');
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('css'); ?>
    <style>
        .opacity-8 {
            opacity: 0.8;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/pengaturan-sistem/index.blade.php ENDPATH**/ ?>