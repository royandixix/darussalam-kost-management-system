<?php $__env->startSection('content'); ?>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value"><?php echo e($records->count()); ?></div>
            </td>

            <td>
                <div class="summary-label">Terverifikasi</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'verified')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Menunggu</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'pending')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value" style="font-size: 11px">
                    Rp<?php echo e(number_format($totalAmount, 0, ',', '.')); ?>

                </div>
            </td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($records->isEmpty()): ?>
        <div class="empty-state">
            Belum terdapat data pembayaran.
        </div>
    <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 4%">No.</th>
                    <th style="width: 8%">Booking</th>
                    <th style="width: 18%">Penghuni</th>
                    <th style="width: 8%">Kamar</th>
                    <th style="width: 13%">Metode</th>
                    <th style="width: 15%">Jumlah</th>
                    <th style="width: 16%">Tanggal</th>
                    <th style="width: 13%">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-center">
                            #<?php echo e($record->booking_id); ?>

                        </td>
                        <td><?php echo e($record->booking?->user?->name ?? '-'); ?></td>
                        <td class="text-center">
                            <?php echo e($record->booking?->room?->room_number ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->payment_method) {
                                'bank_transfer' => 'Transfer Bank',
                                'qris' => 'QRIS',
                                'cod' => 'COD',
                                default => '-',
                            }); ?>

                        </td>
                        <td class="text-right">
                            Rp<?php echo e(number_format($record->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(optional($record->payment_date)->format('d/m/Y H:i') ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->status) {
                                'verified' => 'Terverifikasi',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu',
                            }); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('pdf.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/pdf/reports/payments.blade.php ENDPATH**/ ?>