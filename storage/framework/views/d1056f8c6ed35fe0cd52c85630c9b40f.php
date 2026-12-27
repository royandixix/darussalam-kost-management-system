<?php $__env->startSection('content'); ?>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Pemesanan</div>
                <div class="summary-value"><?php echo e($records->count()); ?></div>
            </td>

            <td>
                <div class="summary-label">Menunggu</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'pending')->count()); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">Disetujui</div>
                <div class="summary-value">
                    <?php echo e($records->where('status', 'approved')->count()); ?>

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
            Belum terdapat data pemesanan.
        </div>
    <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 4%">No.</th>
                    <th style="width: 7%">Kode</th>
                    <th style="width: 15%">Penghuni</th>
                    <th style="width: 8%">Kamar</th>
                    <th style="width: 11%">Tanggal Masuk</th>
                    <th style="width: 8%">Durasi</th>
                    <th style="width: 14%">Total</th>
                    <th style="width: 14%">Pembayaran</th>
                    <th style="width: 12%">Booking</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-center">#<?php echo e($record->id); ?></td>
                        <td><?php echo e($record->user?->name ?? '-'); ?></td>
                        <td class="text-center">
                            <?php echo e($record->room?->room_number ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(optional($record->check_in_date)->format('d/m/Y') ?? '-'); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e($record->duration_month); ?> bulan
                        </td>
                        <td class="text-right">
                            Rp<?php echo e(number_format($record->total_price, 0, ',', '.')); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->payment?->status) {
                                'verified' => 'Terverifikasi',
                                'rejected' => 'Ditolak',
                                'pending' => 'Menunggu',
                                default => 'Belum Ada',
                            }); ?>

                        </td>
                        <td class="text-center">
                            <?php echo e(match ($record->status) {
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'completed' => 'Selesai',
                                default => 'Menunggu',
                            }); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('pdf.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/pdf/reports/bookings.blade.php ENDPATH**/ ?>