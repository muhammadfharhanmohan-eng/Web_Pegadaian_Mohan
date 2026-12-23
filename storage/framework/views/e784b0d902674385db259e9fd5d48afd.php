<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Pegadaian Mohan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        mohan: {
                            950: '#042f24',
                            900: '#064e3b',
                            800: '#065f46',
                            700: '#047857',
                            gold: '#d4af37',
                            goldLight: '#fef3c7'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">
    <aside class="w-64 bg-mohan-950 text-white flex flex-col shrink-0">
        <div class="px-6 py-5 border-b border-emerald-900/60">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-mohan-gold text-mohan-950 font-extrabold flex items-center justify-center shadow">
                    PM
                </div>
                <div>
                    <div class="font-bold tracking-tight text-base">Pegadaian Mohan</div>
                    <div class="text-[11px] text-emerald-200/80">Laravel 13 • Core System</div>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1 text-sm">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg <?php echo e(request()->routeIs('dashboard') ? 'bg-mohan-800 text-mohan-goldLight font-semibold' : 'text-emerald-100 hover:bg-emerald-900/60'); ?>">
                <span>Dashboard</span>
            </a>
            <a href="<?php echo e(route('transaksi.index')); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg <?php echo e(request()->routeIs('transaksi.*') ? 'bg-mohan-800 text-mohan-goldLight font-semibold' : 'text-emerald-100 hover:bg-emerald-900/60'); ?>">
                <span>Transaksi Gadai (SBG)</span>
            </a>
            <a href="<?php echo e(route('pelanggan.index')); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg <?php echo e(request()->routeIs('pelanggan.*') ? 'bg-mohan-800 text-mohan-goldLight font-semibold' : 'text-emerald-100 hover:bg-emerald-900/60'); ?>">
                <span>Data Nasabah</span>
            </a>
            <a href="<?php echo e(route('layanan.index')); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg <?php echo e(request()->routeIs('layanan.*') ? 'bg-mohan-800 text-mohan-goldLight font-semibold' : 'text-emerald-100 hover:bg-emerald-900/60'); ?>">
                <span>Produk & Tarif Gadai</span>
            </a>
        </nav>

        <div class="p-4 border-t border-emerald-900/60 text-xs">
            <div class="text-emerald-200/70 mb-2 truncate"><?php echo e(auth()->user()->name ?? 'Petugas'); ?></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-emerald-900 hover:bg-red-700 text-white font-medium transition">
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-slate-900"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                <p class="text-xs text-slate-500">Manajemen Taksiran, Pinjaman Pokok, Jatuh Tempo & Pelunasan</p>
            </div>
            <a href="<?php echo e(route('transaksi.create')); ?>" class="inline-flex items-center gap-2 bg-mohan-800 hover:bg-mohan-900 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
                + Gadai Baru
            </a>
        </header>

        <div class="p-6 flex-1">
            <?php if(session('success')): ?>
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\pegadaian-mohan\resources\views/layouts/app.blade.php ENDPATH**/ ?>