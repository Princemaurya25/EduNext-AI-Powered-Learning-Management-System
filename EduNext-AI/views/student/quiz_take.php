<?php
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="min-h-screen bg-slate-50 dark:bg-[#080c14] py-8 px-4 flex flex-col items-center">
    <div class="w-full max-w-3xl space-y-6">
        
        <!-- Timer Header bar -->
        <div class="glass-card p-4 border border-slate-100 dark:border-slate-800 flex justify-between items-center sticky top-4 z-50">
            <div>
                <h5 class="font-extrabold text-slate-800 dark:text-slate-200 mb-0"><?= e($quiz['title']) ?></h5>
                <span class="text-3xs text-slate-400 font-semibold uppercase">Timed Assessment Exam</span>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-400 font-bold uppercase"><i class="far fa-hourglass mr-1"></i> Time Remaining:</span>
                <span id="quiz-timer-display" data-duration="<?= (int)$quiz['duration_minutes'] ?>" class="px-4 py-2 bg-dark text-white rounded-xl text-sm font-black tracking-wider">
                    00:00
                </span>
            </div>
        </div>

        <!-- Quiz form -->
        <form action="<?= APP_URL ?>/quiz/submit" method="POST" id="quiz-submit-form" class="space-y-6">
            <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">

            <div class="space-y-4">
                <?php foreach ($questions as $index => $q): ?>
                    <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 space-y-4">
                        <div class="flex gap-2">
                            <span class="h-6 w-6 bg-indigo-500/10 text-indigo-500 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">
                                <?= $index + 1 ?>
                            </span>
                            <h6 class="font-bold text-sm text-slate-800 dark:text-slate-200 mb-0 mt-0.5 leading-relaxed">
                                <?= e($q['question']) ?>
                            </h6>
                        </div>

                        <!-- Multiple choice options -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            <!-- Option A -->
                            <label class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-900/80 flex items-center gap-2.5">
                                <input type="radio" name="answers[<?= $q['id'] ?>]" value="A" class="text-indigo-500 focus:ring-0" required>
                                <span><?= e($q['option_a']) ?></span>
                            </label>

                            <!-- Option B -->
                            <label class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-900/80 flex items-center gap-2.5">
                                <input type="radio" name="answers[<?= $q['id'] ?>]" value="B" class="text-indigo-500 focus:ring-0">
                                <span><?= e($q['option_b']) ?></span>
                            </label>

                            <!-- Option C -->
                            <label class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-900/80 flex items-center gap-2.5">
                                <input type="radio" name="answers[<?= $q['id'] ?>]" value="C" class="text-indigo-500 focus:ring-0">
                                <span><?= e($q['option_c']) ?></span>
                            </label>

                            <!-- Option D -->
                            <label class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-900/80 flex items-center gap-2.5">
                                <input type="radio" name="answers[<?= $q['id'] ?>]" value="D" class="text-indigo-500 focus:ring-0">
                                <span><?= e($q['option_d']) ?></span>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Submit buttons -->
            <div class="flex justify-between items-center bg-white dark:bg-[#101726] p-4 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm">
                <span class="text-2xs text-slate-400"><i class="fas fa-info-circle mr-1"></i> Ensure you solve all questions before submitting.</span>
                <button type="submit" class="btn-primary-premium flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    <span>Submit Answers</span>
                </button>
            </div>
        </form>

    </div>
</div>

<?php
require_once dirname(__DIR__) . '/layouts/footer.php';
?>
