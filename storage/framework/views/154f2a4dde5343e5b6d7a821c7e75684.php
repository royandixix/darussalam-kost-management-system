<?php $__env->startSection('content'); ?>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Laporan</div>
                <div class="summary-value"><?php echo e($records->count()); ?></div>
            </td>

            <td>
                <div class="summary-label">Menunggu</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'pending')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Diproses</div>
                <div class="summary-value">
                    <?php echo e($records->whereIn('status', ['assigned', 'in_progress'])->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Selesai</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'completed')->count()); ?>

                </div>
            </td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($records->isEmpty()): ?>
        <div class="empty-state">
            Belum terdapat laporan maintenance.
        </div>
    <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 4%">No.</th>
                    <th style="width: 13%">Penghuni</th>
                    <th style="width: 7%">Kamar</th>
                    <th style="width: 15%">Judul</th>
                    <th style="width: 25%">Deskripsi</th>
                    <th style="width: 12%">Teknisi</th>
                    <th style="width: 8%">Prioritas</th>
                    <th style="width: 9%">Status</th>
                    <th style="width: 12%">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($record->user?->name ?? '-'); ?></td>
                        <td class="text-center">
                            <?php echo e($record->room?->room_number ?? '-'); ?>

                        </td>
                        <td><?php echo e($record->title); ?></td>
                        <td><?php echo e($record->description); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->status === 'rejected' && $record->rejection_reason): ?>
                                <br><strong>Alasan ditolak:</strong> <?php echo e($record->rejection_reason); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td>
                            <?php echo e($record->assignedTechnician?->name ?? 'Belum ditugaskan'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->priority) {
                                'low' => 'Rendah',
                                'high' => 'Tinggi',
                                default => 'Sedang',
                            }); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->status) {
                                'assigned' => 'Ditugaskan',
                                'in_progress' => 'Dikerjakan',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu',
                            }); ?>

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
<?php echo $__env->make('pdf.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/pdf/reports/maintenance.blade.php ENDPATH**/ ?>