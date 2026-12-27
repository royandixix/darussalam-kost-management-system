<?php $__env->startSection('title', 'Buat Feedback'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<div class="section" style="padding-top: 140px;">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Buat Feedback
                </h2>

                <p class="text-dark mb-0">
                    Berikan penilaian dan masukan berdasarkan pengalaman kamu selama menggunakan layanan Darussalam Kost.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.feedback.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                    Kembali ke Feedback
                </a>
            </div>
        </div>

        <div class="row">

            <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                <div class="box-feature h-100">
                    <span class="flaticon-house"></span>

                    <h3 class="mb-4">
                        Panduan Feedback
                    </h3>

                    <div class="mb-4">
                        <strong>
                            1. Pilih Booking
                        </strong>

                        <p class="text-dark mb-0">
                            Pilih data booking kamar yang ingin kamu beri penilaian.
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>
                            2. Berikan Rating
                        </strong>

                        <p class="text-dark mb-0">
                            Pilih rating sesuai pengalaman kamu selama menggunakan layanan kost.
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>
                            3. Tulis Komentar
                        </strong>

                        <p class="text-dark mb-0">
                            Berikan komentar yang jelas agar pengelola dapat meningkatkan kualitas layanan.
                        </p>
                    </div>

                    <div>
                        <strong>
                            4. Kirim Feedback
                        </strong>

                        <p class="text-dark mb-0">
                            Feedback yang kamu kirim akan masuk ke sistem dan dapat ditinjau oleh admin.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="box-feature h-100">
                    <span class="flaticon-building"></span>

                    <h3 class="mb-4">
                        Form Feedback
                    </h3>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bookings->isEmpty()): ?>

                        <div class="text-center py-4">
                            <h4 class="text-primary mb-3">
                                Belum Ada Booking yang Bisa Dinilai
                            </h4>

                            <p class="text-dark mb-4">
                                Feedback hanya bisa diberikan untuk booking yang sudah disetujui atau selesai dan belum pernah diberi feedback.
                            </p>

                            <a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-primary text-white py-3 px-4">
                                Lihat Booking Saya
                            </a>
                        </div>

                    <?php else: ?>

                        <form action="<?php echo e(route('user.feedback.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Pilih Booking
                                </label>

                                <select
                                    name="booking_id"
                                    class="form-control rounded-0 <?php $__errorArgs = ['booking_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required
                                >
                                    <option value="">
                                        Pilih Booking
                                    </option>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($booking->id); ?>" <?php echo e(($selectedBookingId ?? null) == $booking->id ? 'selected' : ''); ?>>
                                            Booking #<?php echo e($booking->id); ?> - Kamar <?php echo e($booking->room->room_number ?? '-'); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['booking_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Rating
                                </label>

                                <select
                                    name="rating"
                                    class="form-control rounded-0 <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required
                                >
                                    <option value="">
                                        Pilih Rating
                                    </option>

                                    <option value="5" <?php echo e(old('rating') == 5 ? 'selected' : ''); ?>>
                                        ⭐⭐⭐⭐⭐ Sangat Puas
                                    </option>

                                    <option value="4" <?php echo e(old('rating') == 4 ? 'selected' : ''); ?>>
                                        ⭐⭐⭐⭐ Puas
                                    </option>

                                    <option value="3" <?php echo e(old('rating') == 3 ? 'selected' : ''); ?>>
                                        ⭐⭐⭐ Cukup
                                    </option>

                                    <option value="2" <?php echo e(old('rating') == 2 ? 'selected' : ''); ?>>
                                        ⭐⭐ Kurang
                                    </option>

                                    <option value="1" <?php echo e(old('rating') == 1 ? 'selected' : ''); ?>>
                                        ⭐ Buruk
                                    </option>
                                </select>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Komentar
                                </label>

                                <textarea
                                    name="comment"
                                    rows="6"
                                    class="form-control rounded-0 <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="Tuliskan pengalaman kamu selama tinggal di Darussalam Kost..."
                                    required
                                ><?php echo e(old('comment')); ?></textarea>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-primary text-white py-3 px-4">
                                    Kirim Feedback
                                </button>

                                <a href="<?php echo e(route('user.feedback.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                                    Batal
                                </a>
                            </div>
                        </form>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/feedback/create.blade.php ENDPATH**/ ?>