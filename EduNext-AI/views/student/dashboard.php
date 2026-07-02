<?php
ob_start();
?>

<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-white dark:bg-[#101726] p-5 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-1">Happy Learning, <?= e($_SESSION['user_name']) ?>! 🚀</h5>
        <p class="text-xs text-slate-400 mb-0">Track your courses, solve doubts instantly with AI, and download your earned certificates.</p>
    </div>

    <!-- Enrolled Courses Grid -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0">My Enrolled Courses</h5>
            <a href="<?= APP_URL ?>/catalog" class="text-xs text-indigo-600 hover:text-indigo-800 font-bold no-underline flex items-center gap-1">
                Explore catalog <i class="fas fa-arrow-right text-3xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($enrollments)): ?>
                <?php foreach ($enrollments as $e): ?>
                    <div class="glass-card overflow-hidden border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                        <div class="p-5 space-y-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-3xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300 uppercase tracking-wider">
                                <?= e($e['category']) ?>
                            </span>
                            <h4 class="text-base font-bold text-slate-800 dark:text-white leading-snug"><a href="<?= APP_URL ?>/course/view/<?= $e['course_id'] ?>" class="hover:text-indigo-500 text-slate-800 dark:text-white no-underline"><?= e($e['title']) ?></a></h4>
                            <p class="text-xs text-slate-400 mb-0">Instructor: <strong><?= e($e['teacher_name']) ?></strong></p>
                        </div>
                        
                        <!-- Progress status -->
                        <div class="px-5 pb-5 space-y-2">
                            <div class="flex justify-between items-center text-xs text-slate-500 dark:text-slate-400">
                                <span>Progress</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200"><?= e($e['progress_percent']) ?>%</span>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: <?= (int)$e['progress_percent'] ?>%"></div>
                            </div>
                            <div class="pt-2">
                                <a href="<?= APP_URL ?>/course/view/<?= $e['course_id'] ?>" class="w-full py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-950/30 dark:text-indigo-300 dark:hover:bg-indigo-950/50 rounded-xl font-bold text-xs text-center block text-decoration-none transition-colors">
                                    <i class="fas fa-play mr-1"></i> Resume Studying
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full glass-card p-8 text-center text-slate-400 space-y-3">
                    <p class="mb-0">You are not enrolled in any courses yet.</p>
                    <a href="<?= APP_URL ?>/catalog" class="btn-primary-premium inline-block text-decoration-none">Browse Catalog Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Awarded Certificates Section -->
    <?php if (!empty($certificates)): ?>
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4"><i class="fas fa-award text-indigo-500 mr-1.5 animate-pulse"></i> Awarded Certificates of Completion</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($certificates as $c): ?>
                    <div class="p-3 bg-indigo-50/40 dark:bg-indigo-950/20 border border-indigo-500/20 rounded-2xl flex items-center gap-3">
                        <div class="h-10 w-10 bg-indigo-500/10 text-indigo-500 rounded-xl flex items-center justify-center text-xl shrink-0">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h6 class="font-bold text-xs text-slate-800 dark:text-slate-200 truncate mb-0.5"><?= e($c['course_title']) ?></h6>
                            <span class="text-3xs text-slate-400 block font-semibold">Code: <?= e($c['certificate_code']) ?></span>
                            <a href="<?= APP_URL ?>/course/view/<?= $c['course_id'] ?>" class="text-indigo-500 hover:text-indigo-700 font-bold text-3xs no-underline mt-1 block">View & Print Certificate <i class="fas fa-external-link-alt text-4xs"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
