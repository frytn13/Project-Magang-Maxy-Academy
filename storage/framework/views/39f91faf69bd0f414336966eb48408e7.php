

<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body bg-gradient-primary text-white rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1 text-white">
                                    <i class="fas fa-calendar-alt me-2"></i>Manajemen Event
                                </h4>
                                <p class="text-white-50 mb-0">Kelola semua event dengan mudah dan terorganisir</p>
                            </div>
                            <a href="<?php echo e(route('events.create')); ?>" class="btn btn-light btn-lg shadow-sm">
                                <i class="fas fa-plus me-2"></i>Buat Event Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="bg-primary bg-gradient rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-calendar-alt text-white fs-3"></i>
                        </div>
                        <h2 class="mb-1 text-primary fw-bold"><?php echo e($events->total()); ?></h2>
                        <p class="text-muted mb-0 small">Total Event</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="bg-success bg-gradient rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-play-circle text-white fs-3"></i>
                        </div>
                        <h2 class="mb-1 text-success fw-bold">
                            <?php echo e($events->where('start_date', '>=', now()->toDateString())->count()); ?></h2>
                        <p class="text-muted mb-0 small">Event Aktif</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="bg-warning bg-gradient rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-clock text-white fs-3"></i>
                        </div>
                        <h2 class="mb-1 text-warning fw-bold">
                            <?php echo e($events->where('start_date', '>', now()->toDateString())->count()); ?></h2>
                        <p class="text-muted mb-0 small">Event Mendatang</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center py-4">
                        <div class="bg-secondary bg-gradient rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-history text-white fs-3"></i>
                        </div>
                        <h2 class="mb-1 text-secondary fw-bold">
                            <?php echo e($events->where('start_date', '<', now()->toDateString())->count()); ?></h2>
                        <p class="text-muted mb-0 small">Event Selesai</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-0 bg-light"
                                        placeholder="Cari event..." onkeyup="filterEvents()">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-2 justify-content-end">
                                    <button type="button" class="btn btn-outline-primary btn-sm active"
                                        onclick="filterByStatus('all')">
                                        Semua
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm"
                                        onclick="filterByStatus('upcoming')">
                                        Mendatang
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm"
                                        onclick="filterByStatus('ongoing')">
                                        Berlangsung
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        onclick="filterByStatus('past')">
                                        Selesai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row" id="eventsContainer">
            <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-xl-4 col-lg-6 col-md-6 mb-4 event-card" data-status="<?php echo e($event->getStatus()); ?>"
                    data-name="<?php echo e(strtolower($event->name)); ?>">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-gradient-<?php echo e($event->getStatusColor()); ?> text-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white bg-opacity-20 rounded-3 d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas <?php echo e($event->getEventIcon()); ?> text-white fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white"><?php echo e($event->name); ?></h6>
                                        <small class="text-white-50"><?php echo e($event->getStatusText()); ?></small>
                                    </div>
                                </div>
                                <span class="badge bg-white text-<?php echo e($event->getStatusColor()); ?> fw-bold">
                                    <?php echo e($event->getStatusText()); ?>

                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <small class="text-muted"><?php echo e($event->location ?? 'Lokasi belum ditentukan'); ?></small>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-calendar text-success me-2"></i>
                                    <small class="text-muted">
                                        <?php echo e(\Carbon\Carbon::parse($event->start_date)->format('d M Y')); ?>

                                        <?php if($event->end_date): ?>
                                            - <?php echo e(\Carbon\Carbon::parse($event->end_date)->format('d M Y')); ?>

                                        <?php endif; ?>
                                    </small>
                                </div>
                                <?php if($event->description): ?>
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-info-circle text-info me-2 mt-1"></i>
                                        <small class="text-muted"><?php echo e(Str::limit($event->description, 120)); ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex gap-2 mt-auto">
                                <a href="<?php echo e(route('events.edit', $event)); ?>"
                                    class="btn btn-outline-primary btn-sm flex-fill">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <button onclick="viewEventDetails(<?php echo e($event->id); ?>)"
                                    class="btn btn-primary btn-sm flex-fill">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </button>
                            </div>
                            <div class="mt-2">
                                <button onclick="deleteEvent(<?php echo e($event->id); ?>, '<?php echo e($event->name); ?>')"
                                    class="btn btn-outline-danger btn-sm w-100">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <div class="bg-gradient-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-calendar-plus text-white fs-1"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum Ada Event</h4>
                            <p class="text-muted mb-4">Mulai buat event pertama Anda untuk mengelola acara dengan lebih
                                baik</p>
                            <a href="<?php echo e(route('events.create')); ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-2"></i>Buat Event Pertama
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        
        <?php if($events->hasPages()): ?>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        <?php echo e($events->appends(request()->query())->links()); ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show position-fixed"
            style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('dashboard'); ?>
    <style>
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

        .btn:hover {
            transform: translateY(-1px);
        }

        .event-card {
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-4px);
        }

        .badge {
            font-size: 0.75rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.gap-2 {
                flex-direction: column;
            }

            .btn {
                margin-bottom: 0.5rem;
            }
        }
    </style>

    <script>
        function filterEvents() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const eventCards = document.querySelectorAll('.event-card');

            eventCards.forEach(card => {
                const eventName = card.dataset.name;
                const isVisible = eventName.includes(searchTerm);
                card.style.display = isVisible ? 'block' : 'none';
            });
        }

        function filterByStatus(status) {
            // Update active button
            document.querySelectorAll('.btn-group .btn, .d-flex .btn').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
            });
            event.target.classList.remove('btn-outline-primary');
            event.target.classList.add('btn-primary', 'active');

            const eventCards = document.querySelectorAll('.event-card');

            eventCards.forEach(card => {
                const cardStatus = card.dataset.status;
                let isVisible = true;

                switch (status) {
                    case 'upcoming':
                        isVisible = cardStatus === 'upcoming';
                        break;
                    case 'ongoing':
                        isVisible = cardStatus === 'ongoing';
                        break;
                    case 'past':
                        isVisible = cardStatus === 'past';
                        break;
                    default:
                        isVisible = true;
                }

                card.style.display = isVisible ? 'block' : 'none';
            });
        }

        function viewEventDetails(eventId) {
            window.location.href = `/events/${eventId}`;
        }

        function deleteEvent(eventId, eventName) {
            Swal.fire({
                title: 'Hapus Event?',
                text: `Apakah Anda yakin ingin menghapus event "${eventName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/events/${eventId}`;

                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '<?php echo e(csrf_token()); ?>';

                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';

                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/events/index.blade.php ENDPATH**/ ?>