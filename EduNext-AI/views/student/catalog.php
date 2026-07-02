<?php
ob_start();
?>

<div class="space-y-6">
    <!-- Search & Filter Card -->
    <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
        <form action="<?= APP_URL ?>/catalog" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            
            <!-- Search Text -->
            <div class="md:col-span-2">
                <label for="search" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Search Keywords</label>
                <div class="relative">
                    <input type="text" name="search" id="search" class="w-full form-control-premium pl-10" value="<?= e($search) ?>" placeholder="Type courses, titles, tags...">
                    <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                </div>
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Category</label>
                <select name="category" id="category" class="w-full form-control-premium">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $selected_category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Difficulty -->
            <div>
                <label for="difficulty" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Difficulty</label>
                <div class="flex gap-2">
                    <select name="difficulty" id="difficulty" class="w-full form-control-premium">
                        <option value="">All Levels</option>
                        <option value="beginner" <?= $selected_difficulty === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="intermediate" <?= $selected_difficulty === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="advanced" <?= $selected_difficulty === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>
                    
                    <button type="submit" class="btn-primary-premium px-4"><i class="fas fa-filter"></i></button>
                </div>
            </div>

        </form>
    </div>

    <!-- Catalog Courses List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $c): ?>
                <div class="glass-card overflow-hidden border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                    <div class="p-5 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-3xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300 uppercase tracking-wider">
                                <?= e($c['category']) ?>
                            </span>
                            <span class="text-3xs text-slate-400 font-semibold capitalize"><?= e($c['difficulty']) ?></span>
                        </div>
                        <h4 class="text-base font-bold text-slate-800 dark:text-white leading-snug"><a href="<?= APP_URL ?>/course/view/<?= $c['id'] ?>" class="hover:text-indigo-500 text-slate-800 dark:text-white no-underline"><?= e($c['title']) ?></a></h4>
                        <p class="text-xs text-slate-400 leading-relaxed truncate"><?= e($c['description']) ?></p>
                        <p class="text-xs text-slate-500 mb-0">Instructor: <strong><?= e($c['teacher_name']) ?></strong></p>
                    </div>
                    <div class="px-5 py-4 border-t border-slate-50 dark:border-slate-800/60 bg-slate-50/40 dark:bg-slate-900/20 flex justify-between items-center text-xs text-slate-400">
                        <span><i class="fas fa-file-alt mr-1"></i> <?= e($c['total_lessons']) ?> Lessons</span>
                        <a href="<?= APP_URL ?>/course/view/<?= $c['id'] ?>" class="text-indigo-500 hover:text-indigo-700 font-bold no-underline flex items-center gap-1">
                            View Syllabus <i class="fas fa-chevron-right text-3xs"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full glass-card p-8 text-center text-slate-400">
                No courses match your filter options. Try checking your keyword queries!
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
