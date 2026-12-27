<?php $__env->startSection('content'); ?>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Penghuni</div>
                <div class="summary-value"><?php echo e($records->count()); ?></div>
            </td>

            <td>
                <div class="summary-label">Penghuni Aktif</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'active')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Tidak Aktif</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'inactive')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Kamar Ditempati</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'active')->pluck('room_id')->unique()->count()); ?>

                </div>
            </td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($records->isEmpty()): ?>
        <div class="empty-state">
            Belum terdapat data penghuni.
        </div>
    <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 4%">No.</th>
                    <th style="width: 8%">Booking</th>
                    <th style="width: 18%">Nama</th>
                    <th style="width: 14%">Telepon</th>
                    <th style="width: 20%">Email</th>
                    <th style="width: 8%">Kamar</th>
                    <th style="width: 14%">Tanggal Masuk</th>
                    <th style="width: 10%">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-center">
                            <?php echo e($record->booking_id ? '#' . $record->booking_id : '-'); ?>

                        </td>
                        <td><?php echo e($record->name); ?></td>
                        <td><?php echo e($record->phone); ?></td>
                        <td><?php echo e($record->email ?: '-'); ?></td>
                        <td class="text-center">
                            <?php echo e($record->room?->room_number ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(optional($record->check_in_date)->format('d/m/Y') ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e($record->status === 'active' ? 'Aktif' : 'Tidak Aktif'); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('pdf.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/pdf/reports/tenants.blade.php ENDPATH**/ ?>