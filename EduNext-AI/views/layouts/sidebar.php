<?php
$role = getUserRole();
$profilePic = $_SESSION['profile_pic'] ?? null;
$avatarUrl = $profilePic ? asset('uploads/' . $profilePic) : 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($_SESSION['user_email']))) . '?d=mp&s=150';
?>
<aside class="w-64 sidebar-panel h-screen sticky top-0 flex flex-col justify-between p-4 dark:border-slate-800">
    <div class="space-y-6">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-2 py-3">
            <div class="h-10 w-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-md shadow-indigo-500/30">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <h5 class="mb-0 font-extrabold tracking-tight text-lg text-slate-800 dark:text-white">EduNext AI</h5>
                <span class="text-xs text-indigo-600 font-semibold tracking-wider uppercase">LMS Platform</span>
            </div>
        </div>

        <!-- User Profile Card -->
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-2xl flex items-center gap-3 border border-slate-100 dark:border-slate-800/80">
            <img src="<?= $avatarUrl ?>" alt="Avatar" class="w-11 h-11 rounded-full object-cover border-2 border-indigo-500/20">
            <div class="overflow-hidden">
                <h6 class="mb-0 text-sm font-bold truncate text-slate-800 dark:text-slate-200"><?= e($_SESSION['user_name']) ?></h6>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-2xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300 capitalize">
                    <i class="fas fa-user-shield mr-1 text-3xs"></i> <?= e($role) ?>
                </span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-1">
            <a href="<?= APP_URL ?>/dashboard" class="sidebar-link <?= (strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false || $_SERVER['REQUEST_URI'] === '/EduNext-AI/' || $_SERVER['REQUEST_URI'] === '/') ? 'active' : '' ?>">
                <i class="fas fa-chart-line text-lg"></i>
                <span>Dashboard</span>
            </a>

            <?php if ($role === 'admin'): ?>
                <a href="<?= APP_URL ?>/courses" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/courses') !== false ? 'active' : '' ?>">
                    <i class="fas fa-book-open text-lg"></i>
                    <span>Manage Courses</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'teacher'): ?>
                <a href="<?= APP_URL ?>/courses" class="sidebar-link <?= (strpos($_SERVER['REQUEST_URI'], '/courses') !== false || strpos($_SERVER['REQUEST_URI'], '/course/view') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-chalkboard-teacher text-lg"></i>
                    <span>My Courses</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'student'): ?>
                <a href="<?= APP_URL ?>/catalog" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/catalog') !== false ? 'active' : '' ?>">
                    <i class="fas fa-search-location text-lg"></i>
                    <span>Explore Catalog</span>
                </a>
            <?php endif; ?>

            <a href="<?= APP_URL ?>/profile" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/profile') !== false ? 'active' : '' ?>">
                <i class="fas fa-user-circle text-lg"></i>
                <span>My Profile</span>
            </a>
        </nav>
    </div>

    <!-- Theme Toggler and Logout -->
    <div class="space-y-3 pt-4 border-t border-slate-100 dark:border-slate-800">
        <!-- Dark Mode persistence toggle button -->
        <button id="theme-toggle-btn" class="w-full btn btn-outline-dark d-flex align-items-center justify-content-center gap-2 border-2 rounded-xl py-2 text-sm font-semibold dark:border-slate-800 dark:text-slate-200">
            <i class="fas fa-moon"></i> Dark Mode
        </button>

        <a href="<?= APP_URL ?>/logout" class="flex items-center justify-center gap-2 w-full py-2.5 bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-950/20 dark:text-red-400 dark:hover:bg-red-950/40 rounded-xl font-bold text-sm transition-colors text-decoration-none">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
        </a>
    </div>
</aside>
