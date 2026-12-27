<?php $__env->startSection('title', 'Edit Laporan Perbaikan'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<div class="section" style="padding-top: 140px;">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Edit Laporan Perbaikan
                </h2>

                <p class="text-dark mb-0">
                    Perbarui laporan kerusakan sebelum laporan diproses oleh admin atau teknisi.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.maintenance.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                    Kembali ke Laporan
                </a>
            </div>
        </div>

        <div class="row">

            <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                <div class="box-feature h-100">
                    <span class="flaticon-house-3"></span>

                    <h3 class="mb-4">
                        Informasi Edit
                    </h3>

                    <div class="mb-4">
                        <strong>
                            Laporan Masih Menunggu
                        </strong>

                        <p class="text-dark mb-0">
                            Laporan ini masih bisa diedit karena belum diproses oleh admin atau teknisi.
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>
                            Foto Kerusakan
                        </strong>

                        <p class="text-dark mb-0">
                            Jika kamu upload foto baru, foto lama akan diganti otomatis.
                        </p>
                    </div>

                    <div>
                        <strong>
                            Setelah Diproses
                        </strong>

                        <p class="text-dark mb-0">
                            Jika laporan sudah ditugaskan, sedang dikerjakan, atau selesai, laporan tidak bisa diedit lagi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="box-feature h-100">
                    <span class="flaticon-building"></span>

                    <h3 class="mb-4">
                        Form Edit Laporan
                    </h3>

                    <form action="<?php echo e(route('user.maintenance.update', $maintenanceReport)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Kamar
                            </label>

                            <select
                                name="room_id"
                                class="form-control rounded-0 <?php $__errorArgs = ['room_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required
                            >
                                <option value="">Pilih Kamar</option>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($room->id); ?>" <?php echo e(old('room_id', $maintenanceReport->room_id) == $room->id ? 'selected' : ''); ?>>
                                        Kamar <?php echo e($room->room_number); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['room_id'];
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
                                Judul Kerusakan
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="<?php echo e(old('title', $maintenanceReport->title)); ?>"
                                class="form-control rounded-0 <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Contoh: Banyak sarang laba-laba dan kotoran di kamar"
                                required
                            >

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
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
                                Deskripsi Kerusakan
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control rounded-0 <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Jelaskan kerusakan secara detail"
                                required
                            ><?php echo e(old('description', $maintenanceReport->description)); ?></textarea>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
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

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($maintenanceReport->photo): ?>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Foto Saat Ini
                                </label>

                                <div class="border p-3">
                                    <img
                                        src="<?php echo e(asset('storage/' . $maintenanceReport->photo)); ?>"
                                        alt="Foto Kerusakan"
                                        class="img-fluid"
                                        style="max-height: 320px;"
                                    >
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Ganti Foto Kerusakan
                            </label>

                            <input
                                type="file"
                                name="photo"
                                class="form-control rounded-0 <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                accept="image/*"
                                id="maintenancePhotoInput"
                            >

                            <small class="text-black-50">
                                Kosongkan jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                            </small>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['photo'];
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

                        <div class="mb-4 d-none" id="maintenancePhotoPreviewWrapper">
                            <label class="form-label fw-semibold">
                                Preview Foto Baru
                            </label>

                            <div class="border p-3">
                                <img
                                    id="maintenancePhotoPreview"
                                    src=""
                                    alt="Preview Foto Baru"
                                    class="img-fluid mb-3"
                                    style="max-height: 320px;"
                                >

                                <div class="text-black-50" id="maintenancePhotoName"></div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <button type="submit" class="btn btn-primary text-white py-3 px-4">
                                Simpan Perubahan
                            </button>

                            <a href="<?php echo e(route('user.maintenance.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('maintenancePhotoInput');
        const wrapper = document.getElementById('maintenancePhotoPreviewWrapper');
        const image = document.getElementById('maintenancePhotoPreview');
        const name = document.getElementById('maintenancePhotoName');

        if (!input) {
            return;
        }

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                wrapper.classList.add('d-none');
                image.src = '';
                name.innerText = '';
                return;
            }

            image.src = URL.createObjectURL(file);
            name.innerText = file.name;
            wrapper.classList.remove('d-none');
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/maintenance/edit.blade.php ENDPATH**/ ?>