

<?php $__env->startSection('content'); ?>
    <div class="queue-screen">
        
        <div class="top-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-4">
                        <div class="brand">
                            <i class="fas fa-utensils"></i>
                            <span>Antrian Makanan</span>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="session-info">
                            <div class="location-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo e($sessionInfo['lokasi'] ?? 'Ruang Makan Utama'); ?></span>
                            </div>
                            <div class="time-info">
                                <i class="fas fa-clock"></i>
                                <span><?php echo e($sessionInfo['sesi'] ?? 'Sarapan'); ?> -
                                    <?php echo e($sessionInfo['waktu'] ?? '07:00-09:00'); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="top-info">
                            <div class="current-time" id="current-time"><?php echo e(now()->format('H:i:s')); ?></div>
                            <span class="queue-count"><?php echo e($totalQueue ?? 0); ?></span>
                            <button class="fullscreen-toggle" onclick="toggleFullscreen()">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="main-display">
            <div class="container-fluid h-100 px-3">
                <div class="row h-100 align-items-center justify-content-center">
                    <div class="col-12">
                        <div class="display-content">
                            
                            <div class="current-section">
                                <div class="queue-number"><?php echo e($currentNumber ?? 'A001'); ?></div>
                                <div class="participant-info">
                                    <i class="fas fa-user"></i>
                                    <div class="participant-text">
                                        <div class="participant-name"><?php echo e($currentParticipant ?? 'Menunggu Panggilan'); ?>

                                        </div>
                                        <div class="participant-session"><?php echo e($currentSession ?? 'Sesi Makan'); ?></div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="next-section">
                                <div class="next-numbers">
                                    <?php $nextNumbers = $nextNumbers ?? ['A002', 'A003', 'A004', 'A005']; ?>
                                    <?php $__currentLoopData = array_slice($nextNumbers, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $number): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="next-number <?php echo e($index === 0 ? 'next-highlight' : ''); ?>">
                                            <div class="next-value"><?php echo e($number); ?></div>
                                            <div class="next-label"><?php echo e($index + 2); ?></div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bottom-bar">
            <div class="container-fluid">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-info-circle"></i>
                            <span>Silakan ambil makanan saat dipanggil</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-users"></i>
                            <span>Total Antrian: <?php echo e($totalQueue ?? 0); ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Waktu Sekarang: <span id="current-time-bottom"><?php echo e(now()->format('H:i:s')); ?></span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .queue-screen {
            height: 100vh;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* TOP BAR */
        .top-bar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 0;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .brand i {
            color: #4f46e5;
            font-size: 1.2rem;
        }

        .session-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .location-info,
        .time-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
            font-weight: 500;
            opacity: 1;
        }

        .location-info i,
        .time-info i {
            color: #4f46e5;
            font-size: 1rem;
        }

        .location-info span,
        .time-info span {
            color: white;
            font-weight: 600;
        }

        .top-info {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 1rem;
        }

        .current-time {
            font-size: 1.2rem;
            font-weight: 500;
            color: #e2e8f0;
        }

        .queue-count {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            background: rgba(79, 70, 229, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(79, 70, 229, 0.3);
        }

        .fullscreen-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .fullscreen-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* MAIN DISPLAY */
        .main-display {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 2rem 0;
            min-height: 0;
        }

        .display-content {
            text-align: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* CURRENT SECTION */
        .current-section {
            margin-bottom: 4rem;
        }

        .queue-number {
            font-size: 12rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 2rem;
            background: linear-gradient(45deg, #ffffff 0%, #f1f5f9 50%, #e2e8f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow:
                0 0 30px rgba(255, 255, 255, 0.3),
                0 0 60px rgba(255, 255, 255, 0.2),
                0 0 90px rgba(255, 255, 255, 0.1);
            animation: numberPulse 4s ease-in-out infinite;
        }

        @keyframes numberPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.01);
            }
        }

        .participant-info {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .participant-info i {
            font-size: 1.5rem;
            color: #10b981;
            background: rgba(16, 185, 129, 0.1);
            padding: 0.75rem;
            border-radius: 50%;
            border: 2px solid rgba(16, 185, 129, 0.3);
        }

        .participant-text {
            text-align: left;
        }

        .participant-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: white;
        }

        .participant-session {
            font-size: 0.875rem;
            opacity: 0.8;
            color: #cbd5e1;
        }

        /* NEXT SECTION */
        .next-section {
            margin-top: 2rem;
        }

        .next-numbers {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .next-number {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            min-width: 140px;
            transition: all 0.3s ease;
        }

        .next-number:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .next-highlight {
            background: rgba(79, 70, 229, 0.15) !important;
            border-color: rgba(79, 70, 229, 0.4) !important;
            box-shadow: 0 0 30px rgba(79, 70, 229, 0.2);
        }

        .next-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .next-label {
            font-size: 0.75rem;
            opacity: 0.7;
            color: #cbd5e1;
        }

        /* BOTTOM BAR */
        .bottom-bar {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.5rem 0;
            flex-shrink: 0;
        }

        .info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-size: 0.9rem;
        }

        .info-item i {
            color: #4f46e5;
            font-size: 1rem;
        }

        .info-item span {
            color: white;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .queue-number {
                font-size: 8rem;
            }

            .next-numbers {
                gap: 1rem;
            }

            .next-number {
                min-width: 120px;
                padding: 1rem;
            }

            .participant-info {
                padding: 1rem 1.5rem;
            }

            .top-info {
                gap: 0.75rem;
            }

            .queue-count {
                font-size: 1rem;
                padding: 0.2rem 0.5rem;
            }

            .brand {
                font-size: 1rem;
            }

            .current-time {
                font-size: 1rem;
            }

            .session-info {
                font-size: 0.8rem;
                padding: 0.5rem 1rem;
            }

            .location-info,
            .time-info {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .queue-number {
                font-size: 6rem;
            }

            .next-numbers {
                flex-direction: column;
                align-items: center;
            }

            .next-number {
                width: 100%;
                max-width: 200px;
            }

            .top-bar .col-4 {
                text-align: center !important;
                margin-bottom: 0.5rem;
            }

            .bottom-bar .col-md-4 {
                margin-bottom: 1rem;
            }

            .display-content {
                padding: 0 1rem;
            }

            .session-info {
                flex-direction: column;
                gap: 0.25rem;
                padding: 0.5rem;
            }

            .location-info,
            .time-info {
                font-size: 0.8rem;
            }
        }
    </style>

    <script>
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.log('Error attempting to enable fullscreen:', err);
                });
            } else {
                document.exitFullscreen();
            }
        }

        // Update time every second
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('current-time').textContent = timeString;
            document.getElementById('current-time-bottom').textContent = timeString;
        }

        // Auto refresh every 60 seconds
        setInterval(function() {
            location.reload();
        }, 60000);

        // Update time immediately and then every second
        updateTime();
        setInterval(updateTime, 1000);

        // Smooth entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const queueNumber = document.querySelector('.queue-number');
            if (queueNumber) {
                queueNumber.style.opacity = '0';
                queueNumber.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    queueNumber.style.transition = 'all 1s ease-out';
                    queueNumber.style.opacity = '1';
                    queueNumber.style.transform = 'translateY(0)';
                }, 300);
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user_type.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\soft-ui-dashboard-laravel-master\resources\views/antrian/layar.blade.php ENDPATH**/ ?>