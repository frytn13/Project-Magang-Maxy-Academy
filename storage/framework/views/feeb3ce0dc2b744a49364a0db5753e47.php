

<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Manajemen Peserta</h4>
                        <p class="text-muted mb-0">Kelola semua data peserta dengan mudah</p>
                    </div>
                    <a href="<?php echo e(route('peserta.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Peserta Baru
                    </a>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-center p-4" style="min-height: 100px;">
                        <div class="d-flex align-items-center w-100">
                            <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-primary fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1 small">Total Peserta</h6>
                                <h4 class="mb-0 text-primary fw-bold"><?php echo e($peserta->total()); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-center p-4" style="min-height: 100px;">
                        <div class="d-flex align-items-center w-100">
                            <div class="bg-success bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-user-check text-success fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1 small">Aktif Hari Ini</h6>
                                <h4 class="mb-0 text-success fw-bold">
                                    <?php echo e($peserta->where('created_at', '>=', now()->toDateString())->count()); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-center p-4" style="min-height: 100px;">
                        <div class="d-flex align-items-center w-100">
                            <div class="bg-info bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-envelope text-info fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1 small">Dengan Email</h6>
                                <h4 class="mb-0 text-info fw-bold"><?php echo e($peserta->whereNotNull('email')->count()); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-center p-4" style="min-height: 100px;">
                        <div class="d-flex align-items-center w-100">
                            <div class="bg-warning bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-calendar-plus text-warning fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1 small">Bergabung Bulan Ini</h6>
                                <h4 class="mb-0 text-warning fw-bold">
                                    <?php echo e($peserta->where('created_at', '>=', now()->startOfMonth())->count()); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show position-fixed"
                style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Daftar Peserta</h6>
                            <div class="d-flex gap-2">
                                <input type="text" class="form-control form-control-sm" id="searchInput"
                                    placeholder="Cari peserta..." style="width: 200px;">
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="fas fa-filter me-1"></i>Filter
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="filterTable('all')">Semua</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#" onclick="filterTable('today')">Bergabung
                                                Hari Ini</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="filterTable('month')">Bergabung
                                                Bulan Ini</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="participantsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4">#</th>
                                        <th class="border-0">Peserta</th>
                                        <th class="border-0">Email</th>
                                        <th class="border-0">Tanggal Bergabung</th>
                                        <th class="border-0 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $peserta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4">
                                                <span class="badge bg-primary"><?php echo e($peserta->firstItem() + $index); ?></span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="avatar avatar-sm bg-gradient-primary border-radius-lg d-flex align-items-center justify-content-center me-3">
                                                        <?php if($row->profile_photo): ?>
                                                            <img src="<?php echo e(asset('storage/' . $row->profile_photo)); ?>"
                                                                class="avatar avatar-sm rounded-circle" alt="Profile">
                                                        <?php else: ?>
                                                            <span class="text-xs text-white fw-bold">
                                                                <?php echo e(strtoupper(substr($row->name, 0, 1))); ?>

                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 text-sm"><?php echo e($row->name); ?></h6>
                                                        <small class="text-muted">ID: <?php echo e($row->id); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-envelope text-muted me-2"></i>
                                                    <span class="text-sm"><?php echo e($row->email); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar text-muted me-2"></i>
                                                    <span
                                                        class="text-sm"><?php echo e($row->created_at ? $row->created_at->format('d M Y') : '-'); ?></span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="<?php echo e(route('peserta.edit', $row->id)); ?>"
                                                        class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                                        title="Edit Peserta">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button
                                                        onclick="deleteParticipant(<?php echo e($row->id); ?>, '<?php echo e($row->name); ?>')"
                                                        class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip"
                                                        title="Hapus Peserta">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3"
                                                        style="width: 60px; height: 60px;">
                                                        <i class="fas fa-users text-muted fs-3"></i>
                                                    </div>
                                                    <h6 class="text-muted mb-2">Belum Ada Peserta</h6>
                                                    <p class="text-muted small mb-3">Mulai tambah peserta pertama Anda</p>
                                                    <a href="<?php echo e(route('peserta.create')); ?>"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus me-2"></i>Tambah Peserta Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        
                        <?php if($peserta->hasPages()): ?>
                            <div class="card-footer bg-white border-0">
                                <div class="d-flex justify-content-center">
                                    <?php echo e($peserta->links()); ?>

                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Hapus Peserta</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus peserta <strong id="participantName"></strong>?</p>
                        <p class="text-danger small">Data absensi dan antrian yang terkait juga bisa terpengaruh.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form id="deleteForm" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('dashboard'); ?>
    <style>
        .table th {
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .avatar {
            width: 40px;
            height: 40px;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.025);
        }

        .badge {
            font-size: 0.75rem;
        }

        /* Perfect alignment for stat cards */
        .card.h-100 .card-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100px;
        }

        /* Ensure consistent card heights */
        .row .card {
            display: flex;
            flex-direction: column;
        }

        .row .card .card-body {
            flex: 1;
        }
    </style>

    <script>
        function deleteParticipant(participantId, participantName) {
            document.getElementById('participantName').textContent = participantName;
            document.getElementById('deleteForm').action = `/peserta/${participantId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#participantsTable tbody tr');

            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();

                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter functionality
        function filterTable(filter) {
            const rows = document.querySelectorAll('#participantsTable tbody tr');
            const today = new Date().toDateString();

            rows.forEach(row => {
                if (row.cells.length < 4) return; // Skip empty state row

                const joinDate = row.cells[3].textContent.trim();
                let show = true;

                switch (filter) {
                    case 'today':
                        show = joinDate.includes(today.split(' ')[1] + ' ' + today.split(' ')[2]);
                        break;
                    case 'month':
                        const currentMonth = new Date().getMonth();
                        const currentYear = new Date().getFullYear();
                        show = joinDate.includes(currentYear) && joinDate.includes(getMonthName(currentMonth));
                        break;
                    default:
                        show = true;
                }

                row.style.display = show ? '' : 'none';
            });
        }

        function getMonthName(monthIndex) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
            ];
            return months[monthIndex];
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.ToolTip(tooltipTriggerEl);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/peserta/index.blade.php ENDPATH**/ ?>