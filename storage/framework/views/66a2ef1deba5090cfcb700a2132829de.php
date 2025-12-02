

<?php $__env->startSection('content'); ?>
    <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
        <div class="container-fluid py-4">
            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="icon icon-shape icon-lg bg-gradient-primary shadow text-center rounded-circle me-3">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 text-dark">Laporan Absensi</h4>
                                            <p class="text-sm text-secondary mb-0">Pantau performa kehadiran peserta dengan
                                                analisis mendalam</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-3 mt-md-0">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="<?php echo e(route('laporan-absensi.export-excel', request()->query())); ?>"
                                            class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel me-1"></i>Export Excel
                                        </a>
                                        <a href="<?php echo e(route('laporan-absensi.export-pdf', request()->query())); ?>"
                                            class="btn btn-danger btn-sm">
                                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <form method="GET" action="<?php echo e(route('laporan-absensi.index')); ?>" class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label text-sm font-weight-bold">Tanggal Mulai</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm"
                                        value="<?php echo e(request('start_date')); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-sm font-weight-bold">Tanggal Akhir</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm"
                                        value="<?php echo e(request('end_date')); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-sm font-weight-bold">Event</label>
                                    <select name="event_id" class="form-control form-control-sm">
                                        <option value="">Semua Event</option>
                                        <?php $__currentLoopData = $events ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($event->id); ?>"
                                                <?php echo e(request('event_id') == $event->id ? 'selected' : ''); ?>>
                                                <?php echo e($event->nama ?? $event->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-sm font-weight-bold">Peserta</label>
                                    <select name="participant_id" class="form-control form-control-sm">
                                        <option value="">Semua Peserta</option>
                                        <?php $__currentLoopData = $participants ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($participant->id); ?>"
                                                <?php echo e(request('participant_id') == $participant->id ? 'selected' : ''); ?>>
                                                <?php echo e($participant->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-search me-1"></i>Terapkan Filter
                                        </button>
                                        <a href="<?php echo e(route('laporan-absensi.index')); ?>"
                                            class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-undo me-1"></i>Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Hadir</p>
                                        <h5 class="font-weight-bolder"><?php echo e($totalPresent ?? 0); ?></h5>
                                        <p class="mb-0">
                                            <span class="text-success text-sm font-weight-bolder">+12%</span>
                                            dari bulan lalu
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                        <i class="fas fa-check text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Izin</p>
                                        <h5 class="font-weight-bolder"><?php echo e($totalExcused ?? 0); ?></h5>
                                        <p class="mb-0">
                                            <span class="text-warning text-sm font-weight-bolder">0%</span>
                                            dari bulan lalu
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                        <i class="fas fa-exclamation-triangle text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Alpha</p>
                                        <h5 class="font-weight-bolder"><?php echo e($totalAbsent ?? 0); ?></h5>
                                        <p class="mb-0">
                                            <span class="text-danger text-sm font-weight-bolder">-5%</span>
                                            dari bulan lalu
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">
                                        <i class="fas fa-times text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Tingkat Kehadiran</p>
                                        <h5 class="font-weight-bolder"><?php echo e($attendanceRate ?? 0); ?>%</h5>
                                        <p class="mb-0">
                                            <span class="text-info text-sm font-weight-bolder">+8%</span>
                                            dari bulan lalu
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                        <i class="fas fa-chart-line text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Detail Kehadiran Peserta</h6>
                                <div class="d-flex gap-2">
                                    <input type="text" id="tableSearch" class="form-control form-control-sm"
                                        placeholder="Cari peserta..." style="width: 200px;">
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Peserta</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Total Scan</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Hadir</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Izin</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Alpha</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                                                Tingkat Kehadiran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $attendanceByParticipant ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participantData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="mb-0 text-sm">
                                                                <?php echo e($participantData->participant->name ?? 'N/A'); ?></h6>
                                                            <p class="text-xs text-secondary mb-0">
                                                                <?php echo e($participantData->participant->email ?? '-'); ?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle text-center text-sm">
                                                    <span
                                                        class="text-secondary font-weight-bold"><?php echo e($participantData->total ?? 0); ?></span>
                                                </td>
                                                <td class="align-middle text-center text-sm">
                                                    <span
                                                        class="badge badge-sm bg-gradient-success"><?php echo e($participantData->hadir ?? 0); ?></span>
                                                </td>
                                                <td class="align-middle text-center text-sm">
                                                    <span
                                                        class="badge badge-sm bg-gradient-warning"><?php echo e($participantData->izin ?? 0); ?></span>
                                                </td>
                                                <td class="align-middle text-center text-sm">
                                                    <span
                                                        class="badge badge-sm bg-gradient-danger"><?php echo e($participantData->alpha ?? 0); ?></span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <div class="d-flex align-items-center justify-content-center">
                                                        <span
                                                            class="me-2 text-xs font-weight-bold"><?php echo e($participantData->attendance_rate ?? 0); ?>%</span>
                                                        <div class="progress" style="width: 60px;">
                                                            <div class="progress-bar bg-gradient-primary"
                                                                role="progressbar"
                                                                style="width: <?php echo e($participantData->attendance_rate ?? 0); ?>%"
                                                                aria-valuenow="<?php echo e($participantData->attendance_rate ?? 0); ?>"
                                                                aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div
                                                        class="icon icon-shape icon-lg bg-gradient-secondary shadow text-center border-radius-lg mx-auto mb-3">
                                                        <i class="fas fa-users text-white"></i>
                                                    </div>
                                                    <p class="text-sm text-secondary mb-0 font-weight-bold">Belum ada data
                                                        kehadiran</p>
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
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        document.getElementById('tableSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const name = row.querySelector('h6')?.textContent.toLowerCase() || '';
                const email = row.querySelector('p')?.textContent.toLowerCase() || '';

                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/laporan-absensi/index.blade.php ENDPATH**/ ?>