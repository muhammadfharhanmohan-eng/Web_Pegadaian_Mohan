<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas — Pegadaian Mohan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-900 flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-amber-300/30">
    <div class="bg-emerald-950 px-8 py-7 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-400 text-emerald-950 font-black text-xl flex items-center justify-center shadow-lg mb-3">
            PM
        </div>
        <h1 class="text-xl font-bold text-white">Pegadaian Mohan</h1>
        <p class="text-xs text-emerald-200 mt-1">Portal Operasional Petugas & Penaksir</p>
    </div>

    <div class="p-8">
        <?php if(session('success')): ?>
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 py-2 text-xs font-medium">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-3 py-2 text-xs">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Petugas</label>
                <input type="email" name="email" value="<?php echo e(old('email', 'admin@pegadaianmohan.id')); ?>" required
                       class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat sesi perangkat ini
            </label>
            <button type="submit" class="w-full bg-emerald-800 hover:bg-emerald-900 text-white font-semibold py-2.5 rounded-lg text-sm transition shadow">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Akun Demo: <strong>admin@pegadaianmohan.id</strong> / <strong>password123</strong>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\pegadaian-mohan\resources\views/auth/login.blade.php ENDPATH**/ ?>