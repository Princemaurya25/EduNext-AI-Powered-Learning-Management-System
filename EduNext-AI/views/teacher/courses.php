<?php
ob_start();
?>

<div class="space-y-6">
    <div class="flex justify-between items-center bg-white dark:bg-[#101726] p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0">Course Management</h5>
            <p class="text-xs text-slate-400 mb-0">Manage details, lessons, assignments, and timed quiz parameters for your classes.</p>
        </div>
        <a href="<?= APP_URL ?>/course/create" class="btn-primary-premium flex items-center gap-2 text-decoration-none">
            <i class="fas fa-plus"></i>
            <span>Create Course</span>
        </a>
    </div>

    <!-- Active Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $c): ?>
                <div class="glass-card overflow-hidden border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                    <div class="p-5 space-y-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-3xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300 uppercase tracking-wider">
                            <?= e($c['category']) ?>
                        </span>
                        <h4 class="text-base font-bold text-slate-800 dark:text-white leading-snug"><a href="<?= APP_URL ?>/course/view/<?= $c['id'] ?>" class="hover:text-indigo-500 text-slate-800 dark:text-white no-underline"><?= e($c['title']) ?></a></h4>
                        <p class="text-xs text-slate-400 leading-relaxed truncate"><?= e($c['description']) ?></p>
                    </div>
                    <div class="px-5 py-3 border-t border-slate-50 dark:border-slate-800/60 bg-slate-50/40 dark:bg-slate-900/20 flex justify-between items-center text-xs text-slate-400">
                        <span><i class="fas fa-users mr-1"></i> <?= e($c['enrollment_count']) ?> Students</span>
                        <span><i class="fas fa-file-alt mr-1"></i> <?= e($c['total_lessons']) ?> Lessons</span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full glass-card p-6 text-center text-slate-400">
                You haven't designed any courses yet. Click "Create Course" to build one!
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
