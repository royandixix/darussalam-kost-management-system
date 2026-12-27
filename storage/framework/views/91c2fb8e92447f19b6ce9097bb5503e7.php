<?php $__env->startSection('content'); ?>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Jumlah Feedback</div>
                <div class="summary-value"><?php echo e($records->count()); ?></div>
            </td>

            <td>
                <div class="summary-label">Rata-Rata Rating</div>
                <div class="summary-value"><?php echo e($averageRating); ?>/5</div>
            </td>

            <td>
                <div class="summary-label">Rating Baik</div>
                <div class="summary-value">
                    <?php echo e($records->where('rating', '>=', 4)->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Dipublikasikan</div>
                <div class="summary-value">
                    <?php echo e($records->where('is_published', true)->count()); ?>

                </div>
            </td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($records->isEmpty()): ?>
        <div class="empty-state">
            Belum terdapat feedback.
        </div>
    <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 5%">No.</th>
                    <th style="width: 18%">Penghuni</th>
                    <th style="width: 8%">Kamar</th>
                    <th style="width: 9%">Rating</th>
                    <th style="width: 42%">Komentar</th>
                    <th style="width: 9%">Publikasi</th>
                    <th style="width: 14%">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($record->user?->name ?? '-'); ?></td>
                        <td class="text-center">
                            <?php echo e($record->booking?->room?->room_number ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e($record->rating); ?>/5
                        </td>
                        <td><?php echo e($record->comment); ?></td>
                        <td class="text-center">
                            <?php echo e($record->is_published ? 'Ya' : 'Tidak'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(optional($record->created_at)->format('d/m/Y H:i')); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('pdf.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/pdf/reports/feedback.blade.php ENDPATH**/ ?>