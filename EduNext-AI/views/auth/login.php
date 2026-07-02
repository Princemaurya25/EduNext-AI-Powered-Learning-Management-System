<?php
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-slate-950 via-indigo-950 to-violet-950 p-6">
    <div class="w-full max-w-md animate-fade-in">
        <!-- Brand logo and header -->
        <div class="text-center mb-8">
            <div class="h-14 w-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-indigo-500/30 mx-auto mb-4">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">EduNext AI</h2>
            <p class="text-indigo-200 mt-2">Sign in to your learning portal</p>
        </div>

        <!-- Glass card panel -->
        <div class="glass-card p-8 rounded-3xl border border-white/10 shadow-2xl bg-white/5 backdrop-blur-md">
            
            <!-- Session Messages -->
            <?php if ($success = getFlash('success')): ?>
                <div class="alert alert-success border-0 rounded-xl mb-4 bg-emerald-500/10 text-emerald-300 text-sm" role="alert">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error = getFlash('error')): ?>
                <div class="alert alert-danger border-0 rounded-xl mb-4 bg-rose-500/10 text-rose-300 text-sm" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= APP_URL ?>/login" method="POST" id="login-form">
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" class="w-full bg-slate-900/60 border border-white/10 rounded-xl py-3 px-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="name@edunext.com" required>
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Password</label>
                    <input type="password" name="password" id="password" class="w-full bg-slate-900/60 border border-white/10 rounded-xl py-3 px-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="••••••••" required>
                </div>

                <button type="submit" class="w-full btn-primary-premium py-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90">
                    <span>Sign In</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <!-- Demo accounts Helper -->
            <div class="mt-6 p-3 bg-white/5 border border-white/5 rounded-2xl text-xs text-slate-400">
                <p class="font-bold text-slate-300 mb-1">Demo Credentials (Password: password)</p>
                <div class="grid grid-cols-3 gap-1.5">
                    <div>Student: <span class="text-indigo-300 block font-semibold truncate">student@edunext.com</span></div>
                    <div>Teacher: <span class="text-violet-300 block font-semibold truncate">teacher@edunext.com</span></div>
                    <div>Admin: <span class="text-emerald-300 block font-semibold truncate">admin@edunext.com</span></div>
                </div>
            </div>

            <div class="mt-6 text-center text-sm text-slate-400">
                Don't have an account? 
                <a href="<?= APP_URL ?>/register" class="text-indigo-400 hover:text-indigo-300 font-bold no-underline">Sign up now</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once dirname(__DIR__) . '/layouts/footer.php';
?>
