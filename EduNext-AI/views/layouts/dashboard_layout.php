<?php
require_once __DIR__ . '/header.php';
?>

<div class="flex min-h-screen">
    <!-- Sidebar navigation -->
    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content Frame -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Navbar -->
        <header class="h-16 border-b border-slate-100 dark:border-slate-800 bg-white/70 dark:bg-[#101726]/70 backdrop-blur-md sticky top-0 z-50 flex items-center justify-between px-6">
            <div>
                <h4 class="text-lg font-bold mb-0 text-slate-800 dark:text-slate-200"><?= e($title ?? 'Learning Platform') ?></h4>
            </div>

            <!-- Header actions (Search & Notifications) -->
            <div class="flex items-center gap-4">
                <!-- Notifications Dropdown -->
                <div class="dropdown">
                    <button class="relative p-2 text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="far fa-bell text-xl"></i>
                        <?php if (isset($unreadCount) && $unreadCount > 0): ?>
                            <span id="notification-badge" class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-indigo-600 ring-2 ring-white dark:ring-slate-900"></span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-xl border-slate-100 dark:border-slate-800 bg-white dark:bg-[#101726] rounded-2xl w-80 p-0 overflow-hidden" aria-labelledby="notifDropdown">
                        <li class="p-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/40 flex justify-between items-center">
                            <span class="font-bold text-sm text-slate-800 dark:text-slate-200">System Notifications</span>
                            <a href="#" id="clear-notifications" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold no-underline">Clear all</a>
                        </li>
                        <div id="notification-list" class="max-h-64 overflow-y-auto">
                            <?php if (isset($notifications) && !empty($notifications)): ?>
                                <?php foreach ($notifications as $n): ?>
                                    <li class="p-3 border-b border-slate-50 dark:border-slate-800/40 hover:bg-slate-50/50 dark:hover:bg-slate-900/20">
                                        <div class="flex items-start gap-2.5">
                                            <div class="h-2 w-2 rounded-full bg-indigo-500 mt-1.5 <?= $n['is_read'] ? 'invisible' : '' ?>"></div>
                                            <div>
                                                <h6 class="text-xs font-bold mb-0.5 text-slate-800 dark:text-slate-200"><?= e($n['title']) ?></h6>
                                                <p class="text-2xs text-slate-500 mb-1 leading-relaxed"><?= e($n['message']) ?></p>
                                                <small class="text-3xs text-slate-400"><?= date('M d, H:i', strtotime($n['created_at'])) ?></small>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="p-3 text-center text-muted text-xs">No alerts found.</li>
                            <?php endif; ?>
                        </div>
                    </ul>
                </div>
                
                <!-- Extra padding -->
                <div class="border-l border-slate-100 dark:border-slate-800 h-6"></div>
                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <?= date('l, M d Y') ?>
                </div>
            </div>
        </header>

        <!-- Main Body Wrapper -->
        <main class="flex-1 p-6 overflow-y-auto">
            <!-- Flash Message Prompts -->
            <?php if ($success = getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-xl mb-4 p-3 bg-emerald-50 text-emerald-800 dark:bg-emerald-950/20 dark:text-emerald-400" role="alert">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-lg"></i>
                        <div><?= e($success) ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error = getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-xl mb-4 p-3 bg-rose-50 text-rose-800 dark:bg-rose-950/20 dark:text-rose-400" role="alert">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-exclamation-circle text-lg"></i>
                        <div><?= e($error) ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- The main page content fits here -->
            <?= $yield ?? '' ?>
        </main>
    </div>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>
