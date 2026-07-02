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
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Create Account</h2>
            <p class="text-indigo-200 mt-2">Join EduNext AI learning community</p>
        </div>

        <!-- Glass card panel -->
        <div class="glass-card p-8 rounded-3xl border border-white/10 shadow-2xl bg-white/5 backdrop-blur-md">

            <?php if ($error = getFlash('error')): ?>
                <div class="alert alert-danger border-0 rounded-xl mb-4 bg-rose-500/10 text-rose-300 text-sm" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= APP_URL ?>/register" method="POST" id="register-form">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Full Name</label>
                    <input type="text" name="name" id="name" class="w-full bg-slate-900/60 border border-white/10 rounded-xl py-3 px-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="Alex Mercer" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" class="w-full bg-slate-900/60 border border-white/10 rounded-xl py-3 px-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="alex@example.com" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Password</label>
                    <input type="password" name="password" id="password" class="w-full bg-slate-900/60 border border-white/10 rounded-xl py-3 px-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="Minimum 6 characters" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Select Your Role</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="relative flex flex-col p-3 bg-slate-900/60 border border-white/10 rounded-xl cursor-pointer hover:bg-slate-900/80 transition-all">
                            <input type="radio" name="role" value="student" class="absolute top-3 right-3 text-indigo-500 focus:ring-0" checked>
                            <span class="text-white font-bold text-sm mb-0.5"><i class="fas fa-user-graduate text-indigo-400 mr-1.5"></i> Student</span>
                            <span class="text-slate-400 text-3xs">Enroll & study lessons</span>
                        </label>
                        <label class="relative flex flex-col p-3 bg-slate-900/60 border border-white/10 rounded-xl cursor-pointer hover:bg-slate-900/80 transition-all">
                            <input type="radio" name="role" value="teacher" class="absolute top-3 right-3 text-indigo-500 focus:ring-0">
                            <span class="text-white font-bold text-sm mb-0.5"><i class="fas fa-chalkboard-teacher text-violet-400 mr-1.5"></i> Teacher</span>
                            <span class="text-slate-400 text-3xs">Create courses & grade</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full btn-primary-premium py-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90">
                    <span>Create Account</span>
                    <i class="fas fa-user-plus"></i>
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-slate-400">
                Already have an account? 
                <a href="<?= APP_URL ?>/login" class="text-indigo-400 hover:text-indigo-300 font-bold no-underline">Log in here</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once dirname(__DIR__) . '/layouts/footer.php';
?>
