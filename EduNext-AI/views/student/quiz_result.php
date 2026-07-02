<?php
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="min-h-screen bg-slate-50 dark:bg-[#080c14] py-12 px-4 flex flex-col items-center justify-center">
    <div class="w-full max-w-md animate-fade-in text-center">
        
        <!-- Result card -->
        <div class="glass-card p-8 border border-slate-100 dark:border-slate-800 space-y-6">
            
            <div class="text-center space-y-2">
                <h2 class="text-2xl font-black text-slate-800 dark:text-white"><?= e($quiz['title']) ?></h2>
                <p class="text-xs text-slate-400">Quiz Assessment Finished</p>
            </div>

            <!-- Score Dial Indicator -->
            <div class="inline-flex flex-col items-center justify-center p-6 border-4 rounded-full mx-auto w-36 h-36 
                <?= $passed ? 'border-emerald-500/20 bg-emerald-500/5 text-emerald-500' : 'border-rose-500/20 bg-rose-500/5 text-rose-500' ?>">
                <span class="text-3xl font-black"><?= e($score) ?>%</span>
                <span class="text-3xs font-semibold uppercase tracking-wider mt-1 text-slate-400">Score</span>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Correct Answers:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200"><?= e($correct_count) ?> / <?= e($total_questions) ?></span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Passing Threshold:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200"><?= e($quiz['passing_score']) ?>%</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Exam Status:</span>
                    <span class="font-bold uppercase <?= $passed ? 'text-emerald-500' : 'text-rose-500' ?>">
                        <?= $passed ? 'PASSED' : 'FAILED' ?>
                    </span>
                </div>
            </div>

            <!-- Context message -->
            <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-2xl text-xs text-slate-400 leading-normal border border-slate-100 dark:border-slate-800">
                <?php if ($passed): ?>
                    <p class="mb-0 text-emerald-600 dark:text-emerald-400 font-bold"><i class="fas fa-smile mr-1"></i> Outstanding work! You passed this assessment successfully.</p>
                <?php else: ?>
                    <p class="mb-0 text-rose-600 dark:text-rose-400 font-bold"><i class="fas fa-sad-tear mr-1"></i> You did not reach the passing score. Don't worry, review the lesson guides and try again!</p>
                <?php endif; ?>
            </div>

            <a href="<?= APP_URL ?>/course/view/<?= $course['id'] ?>" class="w-full btn-primary-premium py-2.5 font-bold text-center block text-decoration-none shadow-md">
                Return to Classroom
            </a>

        </div>

    </div>
</div>

<?php
require_once dirname(__DIR__) . '/layouts/footer.php';
?>
