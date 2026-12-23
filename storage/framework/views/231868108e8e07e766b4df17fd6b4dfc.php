<?php $__env->startSection('title', 'Transaksi Gadai (SBG)'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="<?php echo e(route('transaksi.index')); ?>" class="px-3 py-1.5 rounded-lg font-semibold <?php echo e(!$status ? 'bg-emerald-900 text-white' : 'bg-slate-100 text-slate-700'); ?>">Semua</a>
            <?php $__currentLoopData = ['aktif' => 'Aktif', 'jatuh_tempo' => 'Jatuh Tempo', 'lunas' => 'Lunas', 'lelang' => 'Lelang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('transaksi.index', ['status' => $key])); ?>" class="px-3 py-1.5 rounded-lg font-semibold <?php echo e($status === $key ? 'bg-emerald-900 text-white' : 'bg-slate-100 text-slate-700'); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a href="<?php echo e(route('transaksi.create')); ?>" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">+ Gadai Baru</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">No. SBG</th>
                    <th class="px-4 py-3">Nasabah</th>
                    <th class="px-4 py-3">Barang</th>
                    <th class="px-4 py-3">Taksiran</th>
                    <th class="px-4 py-3">Pinjaman</th>
                    <th class="px-4 py-3">Sewa Modal</th>
                    <th class="px-4 py-3">Tempo</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-emerald-900"><?php echo e($t->no_sbg); ?></td>
                        <td class="px-4 py-3"><?php echo e($t->pelanggan->nama_lengkap ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($t->nama_barang); ?></td>
                        <td class="px-4 py-3">Rp <?php echo e(number_format($t->nilai_taksiran, 0, ',', '.')); ?></td>
                        <td class="px-4 py-3 font-semibold">Rp <?php echo e(number_format($t->pinjaman_pokok, 0, ',', '.')); ?></td>
                        <td class="px-4 py-3 text-amber-700">Rp <?php echo e(number_format($t->estimasi_sewa_modal, 0, ',', '.')); ?></td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e($t->tanggal_jatuh_tempo?->format('d/m/Y')); ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-[11px] font-semibold
                                <?php if($t->status === 'aktif'): ?> bg-emerald-100 text-emerald-800
                                <?php elseif($t->status === 'lunas'): ?> bg-sky-100 text-sky-800
                                <?php elseif($t->status === 'jatuh_tempo'): ?> bg-amber-100 text-amber-800
                                <?php else: ?> bg-rose-100 text-rose-800 <?php endif; ?>">
                                <?php echo e(strtoupper(str_replace('_', ' ', $t->status))); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="<?php echo e(route('transaksi.edit', $t)); ?>" class="text-xs font-semibold text-amber-700 hover:underline">Edit</a>
                            <form action="<?php echo e(route('transaksi.destroy', $t)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="px-4 py-8 text-center text-slate-400">Belum ada transaksi gadai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100"><?php echo e($transaksis->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pegadaian-mohan\resources\views/transaksi/index.blade.php ENDPATH**/ ?>