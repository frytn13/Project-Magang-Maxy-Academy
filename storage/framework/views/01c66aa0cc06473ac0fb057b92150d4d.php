<?php $__env->startSection('content'); ?>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-75">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-8 shadow-lg border-0">
                                <div class="card-header pb-0 text-left bg-transparent">
                                    <h3 class="font-weight-bolder text-info text-gradient">Selamat Datang Kembali</h3>
                                    <p class="mb-0">Masuk ke Sistem Event & Konsumsi</p>
                                </div>
                                <div class="card-body">
                                    <form role="form" method="POST" action="/session">
                                        <?php echo csrf_field(); ?>
                                        <label>Email</label>
                                        <div class="mb-3">
                                            <input type="email" class="form-control form-control-lg border border-2"
                                                name="email" id="email" placeholder="Masukkan email" value=""
                                                aria-label="Email" aria-describedby="email-addon" required>
                                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="text-danger text-xs mt-2"><?php echo e($message); ?></p>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <label>Kata Sandi</label>
                                        <div class="mb-3">
                                            <input type="password" class="form-control form-control-lg border border-2"
                                                name="password" id="password" placeholder="Masukkan kata sandi"
                                                aria-label="Kata Sandi" aria-describedby="password-addon" required>
                                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="text-danger text-xs mt-2"><?php echo e($message); ?></p>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="rememberMe" checked="">
                                            <label class="form-check-label" for="rememberMe">Ingat saya</label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit"
                                                class="btn bg-gradient-info w-100 mt-4 mb-0 py-3">Masuk</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-4 text-sm mx-auto">
                                        Lupa kata sandi? Reset kata sandi
                                        <a href="/login/forgot-password" class="text-info text-gradient font-weight-bold">di
                                            sini</a>
                                    </p>
                                    <p class="mb-4 text-sm mx-auto">
                                        Belum punya akun?
                                        <a href="register" class="text-info text-gradient font-weight-bold">Daftar</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                                <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                                    style="background-image:url('../assets/img/curved-images/curved6.jpg')"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user_type.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Nugroho\Laragon\laragon\www\Magang\Sistem Absen\soft-ui-dashboard-laravel-master\resources\views/session/login-session.blade.php ENDPATH**/ ?>