

<?php $__env->startSection('content'); ?>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 border-radius-xl bg-gradient-primary position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-primary opacity-9"></div>
                <div class="card-body p-4 position-relative">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="text-white mb-3 font-weight-bold">Antrian Makanan</h2>
                            <p class="text-white opacity-8 mb-4 line-height-1-5">
                                Kelola antrian pengambilan makanan peserta dengan sistem yang efisien dan real-time.
                                Pastikan setiap peserta mendapatkan makanan tepat waktu!
                            </p>
                            <div class="d-flex gap-3 flex-wrap">
                                <button class="btn btn-outline-white btn-sm border-radius-xl px-3 py-2 font-weight-bold"
                                    onclick="startQueue()">
                                    <i class="fas fa-play-circle me-2"></i>Mulai Antrian
                                </button>
                                <button class="btn btn-white btn-sm border-radius-xl px-3 py-2 font-weight-bold"
                                    onclick="viewDisplay()">
                                    <i class="fas fa-tv me-2"></i>Lihat Layar
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4 text-end mt-4 mt-lg-0">
                            <div class="stats-counter">
                                <div class="d-flex align-items-center justify-content-end mb-3">
                                    <div class="icon icon-shape bg-white shadow text-center border-radius-xl me-3">
                                        <i class="fas fa-users text-primary text-lg opacity-9"></i>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="text-white mb-0 font-weight-bolder"><?php echo e($totalQueue ?? 0); ?></h4>
                                        <small class="text-white opacity-7 font-weight-normal">Total Antrian</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end">
                                    <div
                                        class="icon icon-shape bg-gradient-success shadow text-center border-radius-xl me-3">
                                        <i class="fas fa-check-circle text-white text-lg opacity-9"></i>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="text-white mb-0 font-weight-bolder"><?php echo e($servedQueue ?? 0); ?></h4>
                                        <small class="text-white opacity-7 font-weight-normal">Sudah Dilayani</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mb-4 px-3">
        <div class="col-12">
            <div class="card shadow-lg border-0 border-radius-xl bg-gradient-white position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-white opacity-9"></div>
                <div class="card-body p-4 position-relative">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-primary shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-filter text-white"></i>
                                </div>
                                <h6 class="text-dark mb-0 font-weight-bold">Filter & Pengaturan</h6>
                            </div>
                            <form method="GET" action="<?php echo e(url()->current()); ?>" class="d-flex gap-3 flex-wrap">
                                <div class="flex-fill min-width-200">
                                    <label class="text-dark text-sm mb-2 font-weight-bold">
                                        <i class="fas fa-calendar me-1"></i>Tanggal
                                    </label>
                                    <input type="date" name="tanggal"
                                        class="form-control form-control-sm border-radius-xl shadow-sm"
                                        value="<?php echo e(request('tanggal')); ?>" style="border: 1px solid #e9ecef;">
                                </div>
                                <div class="flex-fill min-width-200">
                                    <label class="text-dark text-sm mb-2 font-weight-bold">
                                        <i class="fas fa-calendar-check me-1"></i>Event
                                    </label>
                                    <select name="event_id" class="form-control form-control-sm border-radius-xl shadow-sm"
                                        style="border: 1px solid #e9ecef;">
                                        <option value="">Semua Event</option>
                                        <?php $__currentLoopData = $events ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($event->id); ?>"
                                                <?php echo e(request('event_id') == $event->id ? 'selected' : ''); ?>>
                                                <?php echo e($event->name ?? $event->nama); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="align-self-end">
                                    <button type="submit"
                                        class="btn btn-primary btn-sm border-radius-xl px-4 py-2 font-weight-bold shadow-sm hover-shadow-xl transition-all">
                                        <i class="fas fa-search me-2"></i>Terapkan Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4 text-end mt-4 mt-lg-0">
                            <div class="d-flex justify-content-end gap-2">
                                <button
                                    class="btn btn-outline-primary btn-sm border-radius-xl px-3 py-2 font-weight-bold shadow-sm hover-shadow-xl transition-all"
                                    onclick="generateReport()">
                                    <i class="fas fa-chart-bar me-2"></i>Laporan
                                </button>
                                <button
                                    class="btn btn-outline-success btn-sm border-radius-xl px-3 py-2 font-weight-bold shadow-sm hover-shadow-xl transition-all"
                                    onclick="exportData()">
                                    <i class="fas fa-download me-2"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="container-fluid py-4">
        <div class="row">
            
            <div class="col-12 col-xl-8">
                <div class="card h-100 shadow-lg border-0 border-radius-xl">
                    <div class="card-header pb-0 p-4 bg-gradient-primary border-radius-xl">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-white font-weight-bold">Kontrol Antrian Makanan</h6>
                                <p class="text-xs text-white opacity-8 mb-0">
                                    Gunakan tombol berikut untuk mengatur jalannya antrian makanan.
                                </p>
                            </div>
                            <div class="text-end">
                                <p class="text-xxs text-white opacity-6 mb-1">Nomor antrian sekarang</p>
                                <h5 class="mb-0 text-white font-weight-bolder">
                                    <?php echo e($currentNumber ?? 'A001'); ?>

                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        
                        <div class="row g-3 mb-4">
                            
                            <div class="col-md-4">
                                <div
                                    class="card h-100 shadow-lg border-0 border-radius-xl bg-gradient-warning hover-shadow-xl transition-all">
                                    <div
                                        class="card-body d-flex flex-column justify-content-center text-center text-white p-4">
                                        <div class="mb-3">
                                            <i class="fas fa-volume-up text-white opacity-8" style="font-size: 2rem;"></i>
                                        </div>
                                        <span class="text-sm font-weight-bold mb-2">Nomor Aktif Saat Ini</span>
                                        <h1 class="font-weight-bolder mb-2 text-white" style="font-size: 2.5rem;">
                                            <?php echo e($currentNumber ?? 'A001'); ?>

                                        </h1>
                                        <small class="text-white opacity-7">
                                            <i class="fas fa-clock me-1"></i><?php echo e(now()->format('H:i:s')); ?>

                                        </small>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-md-8">
                                <div class="row g-3">
                                    
                                    <div class="col-md-4 col-4">
                                        <button type="button" onclick="callNextQueue()"
                                            class="btn w-100 border-0 shadow-lg text-white d-flex flex-column justify-content-center border-radius-xl hover-shadow-xl transition-all"
                                            style="background: linear-gradient(135deg,#32d74b,#1e9f3e); min-height: 120px;">
                                            <i class="fas fa-play mb-2 text-white" style="font-size: 1.5rem;"></i>
                                            <span
                                                class="text-xs text-uppercase font-weight-bolder text-white">Panggil</span>
                                            <small class="text-white opacity-7 mt-1">Next Queue</small>
                                        </button>
                                    </div>

                                    
                                    <div class="col-md-4 col-4">
                                        <button type="button" onclick="repeatCall()"
                                            class="btn w-100 border-0 shadow-lg bg-gradient-secondary text-white d-flex flex-column justify-content-center border-radius-xl hover-shadow-xl transition-all"
                                            style="min-height: 120px;">
                                            <i class="fas fa-redo-alt mb-2 text-white" style="font-size: 1.5rem;"></i>
                                            <span
                                                class="text-xs text-uppercase font-weight-bolder text-white">Ulangi</span>
                                            <small class="text-white opacity-7 mt-1">Repeat Call</small>
                                        </button>
                                    </div>

                                    
                                    <div class="col-md-4 col-4">
                                        <button type="button" onclick="skipQueue()"
                                            class="btn w-100 border-0 shadow-lg bg-gradient-warning text-white d-flex flex-column justify-content-center border-radius-xl hover-shadow-xl transition-all"
                                            style="min-height: 120px;">
                                            <i class="fas fa-forward mb-2 text-white" style="font-size: 1.5rem;"></i>
                                            <span
                                                class="text-xs text-uppercase font-weight-bolder text-white">Lewati</span>
                                            <small class="text-white opacity-7 mt-1">Skip Queue</small>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="row g-3 mb-4 text-center">
                            <div class="col-sm-4">
                                <div
                                    class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all position-relative overflow-hidden">
                                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-primary opacity-1">
                                    </div>
                                    <div class="card-body py-4 position-relative">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div
                                                class="icon icon-shape icon-sm bg-white shadow text-center border-radius-xl me-2">
                                                <i class="fas fa-users text-primary text-sm"></i>
                                            </div>
                                            <p class="text-white text-sm mb-0 font-weight-bold">Total Antrian</p>
                                        </div>
                                        <h4 class="mb-0 text-white font-weight-bolder"><?php echo e($totalQueue ?? 0); ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div
                                    class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all position-relative overflow-hidden">
                                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-success opacity-1">
                                    </div>
                                    <div class="card-body py-4 position-relative">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div
                                                class="icon icon-shape icon-sm bg-white shadow text-center border-radius-xl me-2">
                                                <i class="fas fa-check-circle text-success text-sm"></i>
                                            </div>
                                            <p class="text-white text-sm mb-0 font-weight-bold">Sudah Dilayani</p>
                                        </div>
                                        <h4 class="mb-0 text-white font-weight-bolder"><?php echo e($servedQueue ?? 0); ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div
                                    class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all position-relative overflow-hidden">
                                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-warning opacity-1">
                                    </div>
                                    <div class="card-body py-4 position-relative">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div
                                                class="icon icon-shape icon-sm bg-white shadow text-center border-radius-xl me-2">
                                                <i class="fas fa-clock text-warning text-sm"></i>
                                            </div>
                                            <p class="text-white text-sm mb-0 font-weight-bold">Sisa Antrian</p>
                                        </div>
                                        <h4 class="mb-0 text-white font-weight-bolder"><?php echo e($remainingQueue ?? 0); ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div
                            class="card shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-white opacity-9"></div>
                            <div class="card-header pb-0 p-4 bg-gradient-white border-radius-xl position-relative">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="icon icon-shape icon-sm bg-gradient-primary shadow text-center border-radius-xl me-3">
                                            <i class="fas fa-list text-white"></i>
                                        </div>
                                        <h6 class="mb-0 font-weight-bold text-dark">Daftar Antrian</h6>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button
                                            class="btn btn-outline-primary btn-sm border-radius-xl px-3 py-1 font-weight-bold shadow-sm hover-shadow-xl transition-all"
                                            onclick="refreshTable()">
                                            <i class="fas fa-sync-alt me-1"></i>Refresh
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4 position-relative">
                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0 table-hover">
                                        <thead class="bg-gradient-gray-light border-radius-xl">
                                            <tr>
                                                <th
                                                    class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-8 px-3 py-3 border-radius-xl">
                                                    <i class="fas fa-hashtag me-1"></i>Nomor
                                                </th>
                                                <th
                                                    class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-8 px-3 py-3">
                                                    <i class="fas fa-user me-1"></i>Peserta
                                                </th>
                                                <th
                                                    class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-8 px-3 py-3">
                                                    <i class="fas fa-info-circle me-1"></i>Status
                                                </th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-8 px-3 py-3">
                                                    <i class="fas fa-clock me-1"></i>Waktu Scan
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = ($queues ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $queue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <tr class="border-radius-xl hover-bg-light transition-all cursor-pointer"
                                                    onclick="selectQueue('<?php echo e($queue->id); ?>')">
                                                    <td class="px-3 py-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-xs me-3">
                                                                <span
                                                                    class="avatar avatar-xs border-radius-xl bg-gradient-<?php echo e($queue->badgeColor() ?? 'primary'); ?> d-flex align-items-center justify-content-center text-white font-weight-bold text-xs">
                                                                    <?php echo e(strtoupper(substr($queue->nomor ?? 'A', 0, 1))); ?>

                                                                </span>
                                                            </div>
                                                            <p class="text-sm mb-0 font-weight-bolder text-dark">
                                                                <?php echo e($queue->nomor ?? '-'); ?>

                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="px-3 py-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm me-3">
                                                                <img src="<?php echo e($queue->peserta->profile_photo ?? asset('img/default-avatar.png')); ?>"
                                                                    alt="Profile"
                                                                    class="avatar avatar-sm border-radius-xl">
                                                            </div>
                                                            <div>
                                                                <p class="text-sm mb-0 font-weight-bold text-dark">
                                                                    <?php echo e($queue->peserta->nama ?? '-'); ?></p>
                                                                <small
                                                                    class="text-secondary"><?php echo e($queue->peserta->email ?? '-'); ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-3 py-3">
                                                        <span
                                                            class="badge badge-sm bg-gradient-<?php echo e($queue->badgeColor() ?? 'secondary'); ?> border-radius-xl font-weight-bold px-3 py-2">
                                                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                                            <?php echo e($queue->status_label ?? 'Menunggu'); ?>

                                                        </span>
                                                    </td>
                                                    <td class="text-center px-3 py-3">
                                                        <div class="d-flex flex-column align-items-center">
                                                            <span
                                                                class="text-secondary text-xs font-weight-bold"><?php echo e(optional($queue->scan_at)->format('H:i') ?? '-'); ?></span>
                                                            <small
                                                                class="text-secondary opacity-6"><?php echo e(optional($queue->scan_at)->format('d/m') ?? ''); ?></small>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center py-5">
                                                        <div class="d-flex flex-column align-items-center">
                                                            <div
                                                                class="icon icon-shape icon-xl bg-gradient-secondary shadow text-center border-radius-xl mx-auto mb-4">
                                                                <i class="fas fa-users text-white text-lg"></i>
                                                            </div>
                                                            <h6 class="text-secondary mb-2 font-weight-bold">Belum ada data
                                                                antrian</h6>
                                                            <p class="text-sm text-secondary mb-0 opacity-8">
                                                                Data antrian akan muncul setelah peserta melakukan scan QR
                                                                code
                                                            </p>
                                                            <button
                                                                class="btn btn-outline-primary btn-sm border-radius-xl mt-3 px-4 py-2 font-weight-bold shadow-sm hover-shadow-xl transition-all"
                                                                onclick="refreshTable()">
                                                                <i class="fas fa-sync-alt me-2"></i>Refresh Data
                                                            </button>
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

            
            <div class="col-12 col-xl-4">
                
                <div class="card mb-4 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                    <div class="card-header pb-0 p-4 bg-gradient-info border-radius-xl">
                        <h6 class="mb-0 text-white font-weight-bold">
                            <i class="fas fa-info-circle me-2"></i>Info Sesi Makanan
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-sm mb-4 text-secondary">
                            Pilih tanggal dan event di atas untuk melihat detail sesi makanan yang sedang berjalan.
                        </p>
                        <div class="info-list">
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-primary shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary mb-0">Event</p>
                                    <p class="text-sm font-weight-bold text-dark mb-0"><?php echo e($sessionInfo['event'] ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-success shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-utensils text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary mb-0">Sesi</p>
                                    <p class="text-sm font-weight-bold text-dark mb-0"><?php echo e($sessionInfo['sesi'] ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-warning shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary mb-0">Lokasi</p>
                                    <p class="text-sm font-weight-bold text-dark mb-0"><?php echo e($sessionInfo['lokasi'] ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-danger shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary mb-0">Waktu</p>
                                    <p class="text-sm font-weight-bold text-dark mb-0"><?php echo e($sessionInfo['waktu'] ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-info shadow text-center border-radius-xl me-3">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary mb-0">Kapasitas</p>
                                    <p class="text-sm font-weight-bold text-dark mb-0">
                                        <?php echo e($sessionInfo['kapasitas'] ?? 0); ?> peserta</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                    <div class="card-header pb-0 p-4 bg-gradient-success border-radius-xl">
                        <h6 class="mb-0 text-white font-weight-bold">
                            <i class="fas fa-history me-2"></i>Riwayat Panggilan
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="history-list" style="max-height: 300px; overflow-y: auto;">
                            <?php $__empty_1 = true; $__currentLoopData = ($history ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div
                                    class="d-flex align-items-center justify-content-between mb-3 p-3 bg-light border-radius-xl hover-bg-white transition-all">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <span
                                                class="avatar avatar-sm border-radius-xl bg-gradient-primary d-flex align-items-center justify-content-center text-white font-weight-bold text-xs">
                                                <?php echo e(strtoupper(substr($item->nomor ?? 'A', 0, 1))); ?>

                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-weight-bold text-dark mb-0"><?php echo e($item->nomor ?? '-'); ?>

                                            </p>
                                            <small class="text-secondary"><?php echo e($item->peserta->nama ?? '-'); ?></small>
                                        </div>
                                    </div>
                                    <small
                                        class="text-secondary font-weight-bold"><?php echo e(optional($item->called_at)->format('H:i') ?? '-'); ?></small>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center py-4">
                                    <div
                                        class="icon icon-shape icon-lg bg-gradient-secondary shadow text-center border-radius-xl mx-auto mb-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <p class="text-sm text-secondary mb-0 font-weight-bold">
                                        Belum ada riwayat panggilan antrian.
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/antrian-makanan/antrian-makanan.blade.php ENDPATH**/ ?>