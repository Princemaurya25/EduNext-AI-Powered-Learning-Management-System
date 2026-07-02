<?php
ob_start();
?>

<div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Course details panel -->
    <div class="lg:col-span-2 space-y-6">
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 space-y-4">
            <div class="flex gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-3xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300 uppercase tracking-wider">
                    <?= e($course['category']) ?>
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-3xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/50 dark:text-slate-300 capitalize">
                    Difficulty: <?= e($course['difficulty']) ?>
                </span>
            </div>
            
            <h3 class="text-2xl font-black text-slate-800 dark:text-white leading-tight"><?= e($course['title']) ?></h3>
            <p class="text-sm text-slate-400 leading-relaxed"><?= nl2br(e($course['description'])) ?></p>
        </div>

        <!-- Instructor Profile Details -->
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Meet Your Instructor</h5>
            <div class="flex items-start gap-4">
                <div class="h-14 w-14 rounded-full bg-slate-200 overflow-hidden shrink-0">
                    <img src="https://www.gravatar.com/avatar/<?= md5(strtolower(trim($course['teacher_name']))) ?>?d=mp&s=150" alt="Teacher Pic" class="h-full w-full object-cover">
                </div>
                <div>
                    <h6 class="font-bold text-sm text-slate-800 dark:text-slate-200 mb-1"><?= e($course['teacher_name']) ?></h6>
                    <p class="text-xs text-slate-400 leading-relaxed mb-0"><?= e($course['teacher_bio'] ?? 'Instructor at EduNext Learning platform.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Syllabus summary and enroll trigger -->
    <div class="space-y-6">
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 bg-gradient-to-b from-indigo-50/20 to-transparent dark:from-indigo-950/10 dark:to-transparent space-y-4">
            <div class="text-center space-y-2">
                <i class="fas fa-lock text-slate-300 text-3xl dark:text-slate-700 animate-pulse"></i>
                <h6 class="font-bold text-slate-800 dark:text-slate-200">Course Syllabus is Locked</h6>
                <p class="text-3xs text-slate-400 leading-normal">Enroll now to access lessons, pdf notes, video player and AI doubt solving widgets immediately.</p>
            </div>
            
            <a href="<?= APP_URL ?>/course/enroll/<?= $course['id'] ?>" class="w-full btn-primary-premium py-3 font-bold text-center block text-decoration-none shadow-md hover:opacity-90">
                Enroll in Course
            </a>
        </div>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
