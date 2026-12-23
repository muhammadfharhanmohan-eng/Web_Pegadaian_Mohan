<?php $__env->startSection('title', 'Dashboard Operasional'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Pinjaman Pokok Aktif</div>
        <div class="text-2xl font-extrabold text-emerald-900 mt-2">Rp <?php echo e(number_format($totalPinjamanAktif, 0, ',', '.')); ?></div>
        <div class="text-xs text-emerald-700 mt-1">Status gadai berjalan</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Total Nasabah</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-2"><?php echo e($totalPelanggan); ?></div>
        <div class="text-xs text-slate-500 mt-1">Terverifikasi KTP/NIK</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Produk & Tarif Gadai</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-2"><?php echo e($totalLayanan); ?></div>
        <div class="text-xs text-slate-500 mt-1">Emas, Elektronik, BPKB</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Jatuh Tempo</div>
        <div class="text-2xl font-extrabold text-rose-600 mt-2"><?php echo e($totalJatuhTempo); ?></div>
        <div class="text-xs text-slate-500 mt-1">Perlu follow-up / perpanjangan</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-bold text-slate-900 text-sm">Transaksi Gadai Terbaru</h2>
        <a href="<?php echo e(route('transaksi.index')); ?>" class="text-xs font-semibold text-emerald-800 hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">No. SBG</th>
                    <th class="px-5 py-3">Nasabah</th>
                    <th class="px-5 py-3">Barang Jaminan</th>
                    <th class="px-5 py-3">Pinjaman</th>
                    <th class="px-5 py-3">Jatuh Tempo</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-semibold text-emerald-900"><?php echo e($t->no_sbg); ?></td>
                        <td class="px-5 py-3"><?php echo e($t->pelanggan->nama_lengkap ?? '-'); ?></td>
                        <td class="px-5 py-3"><?php echo e($t->nama_barang); ?></td>
                        <td class="px-5 py-3 font-semibold">Rp <?php echo e(number_format($t->pinjaman_pokok, 0, ',', '.')); ?></td>
                        <td class="px-5 py-3 text-slate-600"><?php echo e($t->tanggal_jatuh_tempo?->format('d/m/Y')); ?></td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                <?php if($t->status === 'aktif'): ?> bg-emerald-100 text-emerald-800
                                <?php elseif($t->status === 'lunas'): ?> bg-sky-100 text-sky-800
                                <?php elseif($t->status === 'jatuh_tempo'): ?> bg-amber-100 text-amber-800
                                <?php else: ?> bg-rose-100 text-rose-800 <?php endif; ?>">
                                <?php echo e(strtoupper(str_replace('_', ' ', $t->status))); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada transaksi gadai.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pegadaian-mohan\resources\views/dashboard.blade.php ENDPATH**/ ?>