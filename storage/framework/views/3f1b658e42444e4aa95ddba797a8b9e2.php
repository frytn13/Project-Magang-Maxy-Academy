<?php $__env->startSection('content'); ?>
    
    <div class="row mb-4 px-5">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="text-white mb-2">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </h2>
                            <p class="text-white opacity-8 mb-0">
                                Sistem Event & Konsumsi
                            </p>
                        </div>
                        <div class="col-lg-4 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-3">
                                <div class="text-white text-end">
                                    <div class="small opacity-8">Update terakhir</div>
                                    <div class="fw-bold"><?php echo e(now()->format('H:i')); ?></div>
                                </div>
                                <button class="btn btn-light btn-sm" onclick="refreshDashboard()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mb-4 px-5">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-primary rounded-3 me-3">
                        <i class="fas fa-calendar-alt text-white fs-4"></i>
                    </div>
                    <div class="flex-grow-1 text-content">
                        <h3 class="mb-1"><?php echo e($totalEvents); ?></h3>
                        <p class="text-muted mb-0 small">Total Event</p>
                        <div class="mt-2">
                            <i class="fas fa-calendar-check text-primary opacity-50"></i>
                            <small class="text-primary ms-1">Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-info rounded-3 me-3">
                        <i class="fas fa-users text-white fs-4"></i>
                    </div>
                    <div class="flex-grow-1 text-content">
                        <h3 class="mb-1"><?php echo e($totalPeserta); ?></h3>
                        <p class="text-muted mb-0 small">Total Peserta</p>
                        <div class="mt-2">
                            <i class="fas fa-user-friends text-info opacity-50"></i>
                            <small class="text-info ms-1">Terdaftar</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-success rounded-3 me-3">
                        <i class="fas fa-check-circle text-white fs-4"></i>
                    </div>
                    <div class="flex-grow-1 text-content">
                        <h3 class="mb-1"><?php echo e($hadirHariIni ?? 0); ?></h3>
                        <p class="text-muted mb-0 small">Hadir Hari Ini</p>
                        <?php if($totalPeserta > 0): ?>
                            <div class="mt-2">
                                <i class="fas fa-chart-line text-success opacity-50"></i>
                                <small class="text-success ms-1">
                                    <?php echo e(round((($hadirHariIni ?? 0) / $totalPeserta) * 100)); ?>% kehadiran
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-warning rounded-3 me-3">
                        <i class="fas fa-utensils text-white fs-4"></i>
                    </div>
                    <div class="flex-grow-1 text-content">
                        <h3 class="mb-1"><?php echo e($totalAntrianSaatIni ?? 0); ?></h3>
                        <p class="text-muted mb-0 small">Antrian Aktif</p>
                        <div class="mt-2">
                            <i class="fas fa-clock text-warning opacity-50"></i>
                            <small class="text-warning ms-1">Menunggu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row px-5">
        
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Rekap Absensi 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="chart-absensi" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="quickAddEvent()">
                            <i class="fas fa-plus me-2"></i>Buat Event Baru
                        </button>
                        <button class="btn btn-outline-primary" onclick="quickScanAttendance()">
                            <i class="fas fa-qrcode me-2"></i>Scan Absensi
                        </button>
                        <button class="btn btn-outline-warning" onclick="quickCallQueue()">
                            <i class="fas fa-volume-up me-2"></i>Panggil Antrian
                        </button>
                        <button class="btn btn-outline-info" onclick="viewReports()">
                            <i class="fas fa-chart-bar me-2"></i>Lihat Laporan
                        </button>
                        <button class="btn btn-outline-secondary" onclick="viewQueueDisplay()">
                            <i class="fas fa-tv me-2"></i>Layar Antrian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mb-5 px-3">
        
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Event Aktif</h5>
                    <a href="<?php echo e(route('events.index')); ?>" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $eventAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex align-items-center p-3 mb-2 border rounded">
                            <div class="flex-shrink-0">
                                <div class="icon-shape bg-primary rounded-3 me-3">
                                    <i class="fas <?php echo e($event->getEventIcon()); ?> text-white fs-5"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo e($event->name ?? $event->nama_event); ?></h6>
                                <small class="text-muted">
                                    <?php echo e(\Carbon\Carbon::parse($event->start_date)->format('d M Y')); ?>

                                    <?php if($event->end_date): ?>
                                        - <?php echo e(\Carbon\Carbon::parse($event->end_date)->format('d M Y')); ?>

                                    <?php endif; ?>
                                </small>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="badge bg-success">Aktif</span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-5">
                            <div class="icon-shape bg-light rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                                <i class="fas fa-calendar-plus text-muted fs-4"></i>
                            </div>
                            <h6 class="text-muted mb-2">Belum ada event aktif</h6>
                            <button class="btn btn-primary btn-sm" onclick="quickAddEvent()">
                                <i class="fas fa-plus me-2"></i>Buat Event
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Antrian Makanan</h5>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-warning me-2"><?php echo e(count($antrianSekarang ?? [])); ?> orang</span>
                        <a href="<?php echo e(route('antrian-makanan')); ?>" class="btn btn-sm btn-outline-warning">
                            Kelola
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $antrianSekarang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $queue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div
                            class="d-flex align-items-center p-3 mb-2 border rounded <?php echo e($loop->first ? 'border-warning bg-warning bg-opacity-5' : ''); ?>">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary me-3 fs-6">#<?php echo e($loop->iteration); ?></span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo e($queue->participant->name ?? 'Peserta'); ?></h6>
                                <div class="d-flex align-items-center">
                                    <small class="text-muted me-2">
                                        <i
                                            class="fas fa-clock me-1"></i><?php echo e($queue->meal_time ? $queue->meal_time->format('H:i') : $queue->created_at->format('H:i')); ?>

                                    </small>
                                    <span
                                        class="badge bg-light text-dark"><?php echo e($queue->meal_session->name ?? 'Sesi'); ?></span>
                                </div>
                            </div>
                            <?php if($loop->first): ?>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-success btn-sm" onclick="serveQueue(<?php echo e($queue->id); ?>)">
                                        <i class="fas fa-check me-1"></i>Layani
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-5">
                            <div class="icon-shape bg-light rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                                <i class="fas fa-utensils text-muted fs-4"></i>
                            </div>
                            <h6 class="text-muted mb-2">Antrian Kosong</h6>
                            <p class="text-muted small">Belum ada peserta yang mengantri makan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('dashboard'); ?>
    <style>
        .icon-shape {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease;
        }

        .icon-shape:hover {
            transform: scale(1.05);
        }

        .text-content {
            min-height: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card-body {
            min-height: 100px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }

        .badge {
            font-weight: 500;
            border-radius: 6px;
        }

        .border {
            border-color: #e9ecef !important;
        }

        .rounded {
            border-radius: 8px !important;
        }
    </style>

    <script>
        // Initialize dashboard when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeChart();
        });

        function initializeChart() {
            var ctx = document.getElementById("chart-absensi");
            if (!ctx) return;

            ctx = ctx.getContext("2d");

            var labels = <?php echo json_encode($labels, 15, 512) ?>;
            var dataHadir = <?php echo json_encode($datasetHadir ?? [], 15, 512) ?>;
            var dataIzin = <?php echo json_encode($datasetIzin ?? [], 15, 512) ?>;
            var dataAlpha = <?php echo json_encode($datasetAlpha ?? [], 15, 512) ?>;

            new Chart(ctx, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Hadir",
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: "#198754",
                        borderColor: "#198754",
                        backgroundColor: "rgba(25, 135, 84, 0.1)",
                        fill: true,
                        data: dataHadir,
                    }, {
                        label: "Izin",
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: "#ffc107",
                        borderColor: "#ffc107",
                        backgroundColor: "rgba(255, 193, 7, 0.1)",
                        fill: true,
                        data: dataIzin,
                    }, {
                        label: "Alpha",
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: "#dc3545",
                        borderColor: "#dc3545",
                        backgroundColor: "rgba(220, 53, 69, 0.1)",
                        fill: true,
                        data: dataAlpha,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 8,
                            displayColors: true
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0,0,0,0.05)'
                            },
                            ticks: {
                                padding: 10,
                                color: '#6c757d',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            grid: {
                                drawBorder: false,
                                display: false
                            },
                            ticks: {
                                padding: 10,
                                color: '#6c757d',
                                font: {
                                    size: 12
                                }
                            }
                        },
                    },
                },
            });
        }

        // Quick Actions
        function quickAddEvent() {
            window.location.href = '<?php echo e(route('events.create')); ?>';
        }

        function quickScanAttendance() {
            window.location.href = '<?php echo e(route('absensi-kehadiran.index')); ?>';
        }

        function quickCallQueue() {
            window.location.href = '<?php echo e(route('antrian-makanan')); ?>';
        }

        function viewReports() {
            window.location.href = '<?php echo e(route('laporan-absensi.index')); ?>';
        }

        function viewQueueDisplay() {
            window.location.href = '<?php echo e(route('layar-antrian.index')); ?>';
        }

        function refreshDashboard() {
            location.reload();
        }

        function serveQueue(id) {
            Swal.fire({
                title: 'Melayani Peserta',
                text: 'Peserta sedang dilayani...',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/dashboard.blade.php ENDPATH**/ ?>