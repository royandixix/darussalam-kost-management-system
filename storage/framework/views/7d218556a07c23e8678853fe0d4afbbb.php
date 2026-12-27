<?php $__env->startSection('title', 'Buat Laporan Perbaikan'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<div class="section" style="padding-top: 140px;">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Buat Laporan Perbaikan
                </h2>

                <p class="text-dark mb-0">
                    Laporkan kerusakan fasilitas atau kamar agar dapat segera dicek oleh admin dan teknisi.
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
                        Panduan Laporan
                    </h3>

                    <div class="mb-4">
                        <strong>
                            1. Pilih Kamar
                        </strong>

                        <p class="text-dark mb-0">
                            Pilih kamar yang sesuai dengan booking kamu.
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>
                            2. Isi Judul Kerusakan
                        </strong>

                        <p class="text-dark mb-0">
                            Contoh: lampu rusak, air bocor, pintu macet, atau banyak sarang laba-laba.
                        </p>
                    </div>

                    <div class="mb-4">
                        <strong>
                            3. Upload Foto
                        </strong>

                        <p class="text-dark mb-0">
                            Tambahkan foto kerusakan agar admin dan teknisi lebih mudah melakukan pengecekan.
                        </p>
                    </div>

                    <div>
                        <strong>
                            4. Tunggu Konfirmasi
                        </strong>

                        <p class="text-dark mb-0">
                            Setelah laporan dikirim, status laporan akan diproses oleh admin atau teknisi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="box-feature h-100">
                    <span class="flaticon-building"></span>

                    <h3 class="mb-4">
                        Form Laporan Kerusakan
                    </h3>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rooms->isEmpty()): ?>

                        <div class="text-center py-4">
                            <h4 class="text-primary mb-3">
                                Belum Ada Kamar yang Bisa Dilaporkan
                            </h4>

                            <p class="text-dark mb-4">
                                Kamu belum memiliki booking kamar yang aktif. Laporan perbaikan hanya bisa dibuat untuk kamar yang kamu booking.
                            </p>

                            <a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-primary text-white py-3 px-4">
                                Cari Kamar
                            </a>
                        </div>

                    <?php else: ?>

                        <form action="<?php echo e(route('user.maintenance.store')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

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
                                        <option value="<?php echo e($room->id); ?>" <?php echo e(($selectedRoomId ?? null) == $room->id ? 'selected' : ''); ?>>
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
                                    value="<?php echo e(old('title')); ?>"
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
                                    placeholder="Contoh: Terdapat banyak kotoran dan sarang laba-laba di area kamar, terutama pada bagian sudut ruangan, plafon, dan sekitar dinding."
                                    required
                                ><?php echo e(old('description')); ?></textarea>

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

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Foto Kerusakan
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
                                    Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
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
                                    Preview Foto Kerusakan
                                </label>

                                <div class="border p-3">
                                    <img
                                        id="maintenancePhotoPreview"
                                        src=""
                                        alt="Preview Foto Kerusakan"
                                        class="img-fluid mb-3"
                                        style="max-height: 320px;"
                                    >

                                    <div class="text-black-50" id="maintenancePhotoName"></div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-primary text-white py-3 px-4">
                                    Kirim Laporan
                                </button>

                                <a href="<?php echo e(route('user.maintenance.index')); ?>" class="btn btn-outline-primary py-3 px-4">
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
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/maintenance/create.blade.php ENDPATH**/ ?>