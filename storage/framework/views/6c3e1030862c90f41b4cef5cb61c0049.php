

<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 bg-gradient-primary">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold text-white">Rekapan Absensi</h3>
                                <p class="text-white-50 mb-0">Ringkasan lengkap kehadiran peserta dengan statistik detail</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" onclick="window.print()" class="btn btn-light btn-sm rounded-pill">
                                    <i class="fas fa-print me-1"></i>Cetak Rekapan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold"><?php echo e($totalHadir ?? 0); ?></h4>
                        <small class="opacity-75">Total Hadir</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold"><?php echo e($totalIzin ?? 0); ?></h4>
                        <small class="opacity-75">Total Izin</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-danger text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-times-circle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold"><?php echo e($totalAlpha ?? 0); ?></h4>
                        <small class="opacity-75">Total Alpha</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold"><?php echo e($totalEvent ?? 0); ?></h4>
                        <small class="opacity-75">Jumlah Event</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Summary Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h5 class="fw-bold text-dark mb-3">Ringkasan Kehadiran</h5>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-success rounded-circle p-2 me-3">
                                                <i class="fas fa-check text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?php echo e($totalHadir ?? 0); ?></div>
                                                <small class="text-muted">Peserta Hadir</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-warning rounded-circle p-2 me-3">
                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?php echo e($totalIzin ?? 0); ?></div>
                                                <small class="text-muted">Peserta Izin</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle p-2 me-3">
                                                <i class="fas fa-times text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?php echo e($totalAlpha ?? 0); ?></div>
                                                <small class="text-muted">Peserta Alpha</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-center">
                                            <h2 class="fw-bold text-primary mb-2"><?php echo e($totalScan ?? 0); ?></h2>
                                            <p class="text-muted mb-3">Total Scan</p>
                                            <div class="progress mb-2" style="height: 8px;">
                                                <div class="progress-bar bg-gradient-success" role="progressbar"
                                                    style="width: <?php echo e($persentaseHadir ?? 0); ?>%;"
                                                    aria-valuenow="<?php echo e($persentaseHadir ?? 0); ?>" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                            <small class="text-muted"><?php echo e($persentaseHadir ?? 0); ?>% Tingkat
                                                Kehadiran</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-center">
                                <div class="bg-light rounded-3 p-4">
                                    <i class="fas fa-chart-pie fa-3x text-primary mb-3"></i>
                                    <h6 class="fw-bold text-dark">Periode</h6>
                                    <p class="text-muted mb-0"><?php echo e($periodeLabel ?? 'Semua Waktu'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter and Recent Activity -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-4">Filter & Rekap per Event</h5>

                        <!-- Filter Form -->
                        <form method="GET" action="<?php echo e(route('rekapan-absensi.index')); ?>" class="row g-3 mb-4">
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label fw-semibold text-muted small">Dari Tanggal</label>
                                <input type="date" name="from" class="form-control form-control-sm rounded-pill"
                                    value="<?php echo e(request('from')); ?>">
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label fw-semibold text-muted small">Sampai Tanggal</label>
                                <input type="date" name="to" class="form-control form-control-sm rounded-pill"
                                    value="<?php echo e(request('to')); ?>">
                            </div>
                            <div class="col-lg-4 col-md-12">
                                <label class="form-label fw-semibold text-muted small">Event</label>
                                <div class="d-flex gap-2">
                                    <select name="event_id" class="form-select form-select-sm rounded-pill flex-grow-1">
                                        <option value="">Semua Event</option>
                                        <?php $__currentLoopData = $eventOptions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($event->id); ?>"
                                                <?php echo e(request('event_id') == $event->id ? 'selected' : ''); ?>>
                                                <?php echo e($event->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Event Summary -->
                        <div class="event-summary">
                            <?php $__empty_1 = true; $__currentLoopData = $rekapPerEvent ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div
                                    class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-light">
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-dark mb-1"><?php echo e($row->event_name); ?></div>
                                        <small class="text-muted">
                                            Scan: <?php echo e($row->total_scan); ?> • Hadir: <?php echo e($row->total_hadir); ?> • Izin:
                                            <?php echo e($row->total_izin); ?> • Alpha: <?php echo e($row->total_alpha); ?>

                                        </small>
                                        <div class="progress mt-2" style="height: 4px;">
                                            <div class="progress-bar bg-gradient-success" role="progressbar"
                                                style="width: <?php echo e($row->persentase_hadir); ?>%;"
                                                aria-valuenow="<?php echo e($row->persentase_hadir); ?>" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="text-end ms-3">
                                        <div class="fw-bold text-primary"><?php echo e($row->persentase_hadir); ?>%</div>
                                        <small class="text-muted">Kehadiran</small>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-times fa-3x mb-3 text-info"></i>
                                    <p class="mb-0">Belum ada data rekap event</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-4">Absensi Terbaru</h5>
                        <small class="text-muted d-block mb-3"><?php echo e($periodeLabel ?? 'Semua waktu'); ?></small>

                        <div class="recent-activity">
                            <?php $__empty_1 = true; $__currentLoopData = $recentAttendances ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div
                                    class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light">
                                    <div>
                                        <div class="fw-semibold text-dark"><?php echo e($item->user_name); ?></div>
                                        <small class="text-muted">
                                            <?php echo e($item->event_name); ?> • <?php echo e($item->scan_time->format('d/m/Y H:i')); ?>

                                        </small>
                                    </div>
                                    <span
                                        class="badge
                                        <?php if($item->status === 'hadir'): ?> bg-success
                                        <?php elseif($item->status === 'izin'): ?> bg-warning text-dark
                                        <?php else: ?> bg-danger <?php endif; ?> rounded-pill px-3 py-1">
                                        <?php echo e(ucfirst($item->status)); ?>

                                    </span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-clipboard-list fa-3x mb-3 text-info"></i>
                                    <p class="mb-0">Belum ada aktivitas absensi</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participant Summary Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark">Rekap per Peserta</h6>
                        <small class="text-muted">Total Peserta: <?php echo e(count($rekapPerPeserta ?? [])); ?></small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="fw-bold ps-4 text-white">Peserta</th>
                                        <th class="fw-bold text-center text-white">Hadir</th>
                                        <th class="fw-bold text-center text-white">Izin</th>
                                        <th class="fw-bold text-center text-white">Alpha</th>
                                        <th class="fw-bold text-center text-white">Total Scan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $rekapPerPeserta ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr class="align-middle">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo e(asset('assets/img/team-1.jpg')); ?>"
                                                        class="rounded-circle me-3 border" width="40" height="40"
                                                        alt="avatar">
                                                    <div>
                                                        <div class="fw-bold text-dark"><?php echo e($row->user_name); ?></div>
                                                        <small class="text-muted"><?php echo e($row->email ?? '-'); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-success rounded-pill px-3 py-1"><?php echo e($row->hadir); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-warning text-dark rounded-pill px-3 py-1"><?php echo e($row->izin); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-danger rounded-pill px-3 py-1"><?php echo e($row->alpha); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-info text-dark rounded-pill px-3 py-1"><?php echo e($row->total_scan); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-users fa-4x mb-3 text-info"></i>
                                                    <h6 class="fw-bold">Belum ada data rekap peserta</h6>
                                                    <p class="mb-0">Data akan muncul setelah peserta melakukan absensi
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>
    <style>
        @media print {

            .sidebar,
            .navbar,
            .btn,
            .card-header .btn {
                display: none !important;
            }

            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
            }

            .container-fluid {
                padding: 0 !important;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/rekapan-absensi/index.blade.php ENDPATH**/ ?>