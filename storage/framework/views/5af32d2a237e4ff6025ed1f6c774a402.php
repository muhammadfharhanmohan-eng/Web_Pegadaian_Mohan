<?php $__env->startSection('title', 'Produk & Tarif Gadai'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-bold text-slate-900 text-sm">Daftar Produk Layanan Pegadaian Mohan</h2>
        <a href="<?php echo e(route('layanan.create')); ?>" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">+ Tambah Produk</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Nama Layanan</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Sewa Modal</th>
                    <th class="px-5 py-3">Tenor</th>
                    <th class="px-5 py-3">Maks. LTV</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__currentLoopData = $layanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-bold text-emerald-900"><?php echo e($l->kode_layanan); ?></td>
                        <td class="px-5 py-3 font-semibold"><?php echo e($l->nama_layanan); ?></td>
                        <td class="px-5 py-3"><?php echo e($l->kategori_barang); ?></td>
                        <td class="px-5 py-3"><?php echo e($l->bunga_persen); ?>%</td>
                        <td class="px-5 py-3"><?php echo e($l->tenor_hari); ?> hari</td>
                        <td class="px-5 py-3"><?php echo e($l->ltv_persen); ?>%</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="<?php echo e(route('layanan.edit', $l)); ?>" class="text-xs font-semibold text-amber-700 hover:underline">Edit</a>
                            <form action="<?php echo e(route('layanan.destroy', $l)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pegadaian-mohan\resources\views/layanan/index.blade.php ENDPATH**/ ?>