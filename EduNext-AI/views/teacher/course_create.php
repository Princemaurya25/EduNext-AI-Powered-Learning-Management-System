<?php
ob_start();
?>

<div class="max-w-3xl mx-auto">
    <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
        <div class="flex items-center gap-2 mb-6">
            <a href="<?= APP_URL ?>/dashboard" class="text-slate-400 hover:text-indigo-500 transition-colors"><i class="fas fa-arrow-left text-lg"></i></a>
            <h4 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-0">Create New Course</h4>
        </div>

        <form action="<?= APP_URL ?>/course/create" method="POST" enctype="multipart/form-data" class="space-y-4">
            
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Course Title</label>
                <input type="text" name="title" id="title" class="w-full form-control-premium" placeholder="e.g. Master the Fundamentals of Python Programming" required>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Course Description</label>
                <textarea name="description" id="description" rows="5" class="w-full form-control-premium" placeholder="Detail what students will learn, expectations, and coursework..." required></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Category</label>
                    <input type="text" name="category" id="category" class="w-full form-control-premium" placeholder="e.g. Programming, Databases" required>
                </div>
                
                <div>
                    <label for="difficulty" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Difficulty Level</label>
                    <select name="difficulty" id="difficulty" class="w-full form-control-premium">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Upload Thumbnail Image</label>
                <input type="file" name="thumbnail" id="thumbnail" class="w-full form-control-premium" accept="image/*">
                <p class="text-3xs text-slate-400 mt-1">Leave blank to use the default course thumbnail.</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="submit" class="btn-primary-premium flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Create Course</span>
                </button>
            </div>

        </form>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
