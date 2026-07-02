<?php
ob_start();
?>

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Course edit bar -->
    <div class="flex justify-between items-center bg-white dark:bg-[#101726] p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="<?= APP_URL ?>/dashboard" class="text-slate-400 hover:text-indigo-500 transition-colors"><i class="fas fa-arrow-left text-lg"></i></a>
            <div>
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0"><?= e($course['title']) ?></h5>
                <span class="text-xs text-indigo-600 font-semibold uppercase">Course Administration Panel</span>
            </div>
        </div>
        <a href="<?= APP_URL ?>/course/delete/<?= $course['id'] ?>" class="btn btn-outline-danger border border-red-500 text-red-500 hover:bg-red-500 hover:text-white rounded-xl py-2 px-3 text-xs font-bold transition-all" onclick="return confirm('Are you sure you want to delete this course and all its lessons, quizzes, and assignments? This action is permanent.');">
            <i class="fas fa-trash-alt mr-1"></i> Delete Course
        </a>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-white dark:bg-[#101726] p-2 rounded-2xl border border-slate-100 dark:border-slate-800 flex gap-2 overflow-x-auto shadow-sm">
        <button class="tab-btn px-4 py-2 text-xs font-bold rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900/60 transition-all active-tab" data-tab="settings-tab">
            <i class="fas fa-cog mr-1.5"></i> Course Settings
        </button>
        <button class="tab-btn px-4 py-2 text-xs font-bold rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900/60 transition-all" data-tab="lessons-tab">
            <i class="fas fa-film mr-1.5"></i> Lessons (<?= count($lessons) ?>)
        </button>
        <button class="tab-btn px-4 py-2 text-xs font-bold rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900/60 transition-all" data-tab="assignments-tab">
            <i class="fas fa-file-invoice mr-1.5"></i> Assignments (<?= count($assignments) ?>)
        </button>
        <button class="tab-btn px-4 py-2 text-xs font-bold rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900/60 transition-all" data-tab="quizzes-tab">
            <i class="fas fa-puzzle-piece mr-1.5"></i> Quizzes (<?= count($quizzes) ?>)
        </button>
    </div>

    <!-- Tab Contents -->
    
    <!-- 1. Settings Tab -->
    <div id="settings-tab" class="tab-pane animate-fade-in space-y-6">
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Edit Course Metadata</h5>
            
            <form action="<?= APP_URL ?>/course/edit/<?= $course['id'] ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Course Title</label>
                    <input type="text" name="title" id="title" class="w-full form-control-premium" value="<?= e($course['title']) ?>" required>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Course Description</label>
                    <textarea name="description" id="description" rows="5" class="w-full form-control-premium" required><?= e($course['description']) ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Category</label>
                        <input type="text" name="category" id="category" class="w-full form-control-premium" value="<?= e($course['category']) ?>" required>
                    </div>
                    
                    <div>
                        <label for="difficulty" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Difficulty Level</label>
                        <select name="difficulty" id="difficulty" class="w-full form-control-premium">
                            <option value="beginner" <?= $course['difficulty'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                            <option value="intermediate" <?= $course['difficulty'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                            <option value="advanced" <?= $course['difficulty'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="thumbnail" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Change Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail" class="w-full form-control-premium" accept="image/*">
                    <p class="text-3xs text-slate-400 mt-1">Leave blank to keep existing thumbnail.</p>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="submit" class="btn-primary-premium flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Save Course Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Lessons Tab -->
    <div id="lessons-tab" class="tab-pane hidden animate-fade-in grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lessons list -->
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Lessons List</h5>
                <?php if (!empty($lessons)): ?>
                    <div class="space-y-3">
                        <?php foreach ($lessons as $index => $ls): ?>
                            <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800 flex justify-between items-center gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-9 w-9 bg-indigo-500/10 text-indigo-500 rounded-lg flex items-center justify-center font-bold text-xs shrink-0">
                                        <?= $index + 1 ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="font-bold text-sm text-slate-800 dark:text-slate-200 truncate mb-0.5"><?= e($ls['title']) ?></h6>
                                        <p class="text-3xs text-slate-400 mb-0">
                                            <?php if ($ls['video_url']): ?>
                                                <i class="fas fa-video mr-1"></i> Video
                                            <?php endif; ?>
                                            <?php if ($ls['pdf_path']): ?>
                                                <span class="ml-2"><i class="far fa-file-pdf mr-1"></i> PDF Notes</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <a href="<?= APP_URL ?>/lesson/delete/<?= $ls['id'] ?>" class="text-red-500 hover:text-red-700 p-2" onclick="return confirm('Delete this lesson?');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-slate-400 text-center text-xs py-4">No lessons added to this course yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Add lesson form -->
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 h-fit">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Add Lesson</h5>
            <form action="<?= APP_URL ?>/lesson/create" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                
                <div>
                    <label for="lesson_title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Lesson Title</label>
                    <input type="text" name="title" id="lesson_title" class="w-full form-control-premium" placeholder="e.g. Setting up the Environment" required>
                </div>

                <div>
                    <label for="lesson_content" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Text Material / Content</label>
                    <textarea name="content" id="lesson_content" rows="4" class="w-full form-control-premium" placeholder="Lesson body text or study details..."></textarea>
                </div>

                <div>
                    <label for="video" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Upload Video Lesson (MP4)</label>
                    <input type="file" name="video" id="video" class="w-full form-control-premium" accept="video/mp4">
                </div>

                <div>
                    <label for="video_embed_url" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Or Video Embed Link</label>
                    <input type="url" name="video_embed_url" id="video_embed_url" class="w-full form-control-premium" placeholder="e.g. YouTube or Vimeo link">
                </div>

                <div>
                    <label for="pdf_notes" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Upload PDF Study Notes</label>
                    <input type="file" name="pdf_notes" id="pdf_notes" class="w-full form-control-premium" accept="application/pdf">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Sort Order Index</label>
                    <input type="number" name="sort_order" id="sort_order" class="w-full form-control-premium" value="0">
                </div>

                <button type="submit" class="w-full btn-primary-premium flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Save Lesson</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. Assignments Tab -->
    <div id="assignments-tab" class="tab-pane hidden animate-fade-in grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List -->
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Assignments List</h5>
                <?php if (!empty($assignments)): ?>
                    <div class="space-y-3">
                        <?php foreach ($assignments as $as): ?>
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <h6 class="font-bold text-sm text-slate-800 dark:text-slate-200 mb-1"><?= e($as['title']) ?></h6>
                                        <p class="text-xs text-slate-400 leading-relaxed"><?= e($as['description']) ?></p>
                                        <div class="flex flex-wrap gap-3 mt-2 text-3xs text-slate-400">
                                            <span><i class="far fa-calendar-alt mr-1"></i> Due: <?= date('M d, Y H:i', strtotime($as['due_date'])) ?></span>
                                            <?php if ($as['file_path']): ?>
                                                <a href="<?= asset('uploads/' . $as['file_path']) ?>" download class="text-indigo-500 hover:text-indigo-700 no-underline font-semibold"><i class="far fa-file-pdf mr-1"></i> Reference File</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-slate-400 text-center text-xs py-4">No assignments created yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Create Form -->
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 h-fit">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Add Assignment</h5>
            <form action="<?= APP_URL ?>/assignment/create" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

                <div>
                    <label for="assign_title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Title</label>
                    <input type="text" name="title" id="assign_title" class="w-full form-control-premium" placeholder="e.g. Database Indexing Lab" required>
                </div>

                <div>
                    <label for="assign_desc" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Description / Requirements</label>
                    <textarea name="description" id="assign_desc" rows="4" class="w-full form-control-premium" placeholder="Describe instructions and parameters..." required></textarea>
                </div>

                <div>
                    <label for="assignment_file" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Attached Instruction File (PDF)</label>
                    <input type="file" name="assignment_file" id="assignment_file" class="w-full form-control-premium" accept="application/pdf">
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Due Date & Time</label>
                    <input type="datetime-local" name="due_date" id="due_date" class="w-full form-control-premium" required>
                </div>

                <button type="submit" class="w-full btn-primary-premium flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Save Assignment</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 4. Quizzes Tab -->
    <div id="quizzes-tab" class="tab-pane hidden animate-fade-in grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List -->
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
                <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Quizzes List</h5>
                <?php if (!empty($quizzes)): ?>
                    <div class="space-y-3">
                        <?php foreach ($quizzes as $qz): ?>
                            <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h6 class="font-bold text-sm text-slate-800 dark:text-slate-200 mb-0.5"><?= e($qz['title']) ?></h6>
                                        <span class="text-3xs text-slate-400"><i class="far fa-clock mr-1"></i> <?= e($qz['duration_minutes']) ?> Minutes | Passing: <?= e($qz['passing_score']) ?>%</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-slate-400 text-center text-xs py-4">No quizzes designed for this course yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Create Form with dynamic JS Questions Generator -->
        <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 h-fit">
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Add Quiz</h5>
            <form action="<?= APP_URL ?>/quiz/create" method="POST" id="quiz-builder-form" class="space-y-4">
                <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

                <div>
                    <label for="quiz_title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Quiz Title</label>
                    <input type="text" name="title" id="quiz_title" class="w-full form-control-premium" placeholder="e.g. PHP Basics Quiz" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="duration_minutes" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Duration (Min)</label>
                        <input type="number" name="duration_minutes" id="duration_minutes" class="w-full form-control-premium" value="15" min="1" required>
                    </div>
                    <div>
                        <label for="passing_score" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Passing Score (%)</label>
                        <input type="number" name="passing_score" id="passing_score" class="w-full form-control-premium" value="60" min="1" max="100" required>
                    </div>
                </div>

                <!-- Interactive Question Cards Container -->
                <div class="border-t border-slate-100 dark:border-slate-800 pt-4 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Quiz Questions Builder</span>
                        <button type="button" id="add-question-btn" class="btn btn-2xs border border-indigo-500 text-indigo-500 hover:bg-indigo-500 hover:text-white rounded-lg py-1 px-2 text-2xs font-bold">
                            <i class="fas fa-plus mr-1"></i> Add Question
                        </button>
                    </div>

                    <div id="questions-builder-container" class="space-y-4 max-h-72 overflow-y-auto pr-1">
                        <!-- Questions will be injected here by Javascript -->
                    </div>
                </div>

                <button type="submit" class="w-full btn-primary-premium flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Quiz & Questions</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Tabs & Question Builder Scripts -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Tab switching logic
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.dataset.tab;
            
            tabBtns.forEach(b => {
                b.classList.remove('active-tab', 'bg-indigo-600', 'text-white');
                b.classList.add('text-slate-500', 'dark:text-slate-400');
            });
            tabPanes.forEach(p => p.classList.add('hidden'));

            btn.classList.add('active-tab', 'bg-indigo-600', 'text-white');
            btn.classList.remove('text-slate-500', 'dark:text-slate-400');
            document.getElementById(targetTab).classList.remove('hidden');
        });
    });

    // Preset active tab color
    const active = document.querySelector('.active-tab');
    if (active) {
        active.classList.add('bg-indigo-600', 'text-white');
        active.classList.remove('text-slate-500', 'dark:text-slate-400');
    }

    // 2. Interactive Questions Generator
    const addQBtn = document.getElementById('add-question-btn');
    const qContainer = document.getElementById('questions-builder-container');
    let questionIndex = 0;

    function createQuestionCard() {
        const card = document.createElement('div');
        card.className = 'p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl space-y-2 relative';
        
        card.innerHTML = `
            <button type="button" class="absolute top-2 right-2 text-red-400 hover:text-red-600 delete-q-btn text-xs"><i class="fas fa-times"></i></button>
            <div class="text-2xs font-bold text-indigo-500 mb-1">Question #${questionIndex + 1}</div>
            
            <input type="text" name="questions[${questionIndex}]" class="w-full form-control-premium p-1.5 text-xs" placeholder="Type question statement here" required>
            
            <div class="grid grid-cols-2 gap-2 text-2xs">
                <div>
                    <label class="text-3xs text-slate-400">Option A</label>
                    <input type="text" name="option_a[${questionIndex}]" class="w-full form-control-premium p-1.5 text-2xs" placeholder="Option A" required>
                </div>
                <div>
                    <label class="text-3xs text-slate-400">Option B</label>
                    <input type="text" name="option_b[${questionIndex}]" class="w-full form-control-premium p-1.5 text-2xs" placeholder="Option B" required>
                </div>
                <div>
                    <label class="text-3xs text-slate-400">Option C</label>
                    <input type="text" name="option_c[${questionIndex}]" class="w-full form-control-premium p-1.5 text-2xs" placeholder="Option C" required>
                </div>
                <div>
                    <label class="text-3xs text-slate-400">Option D</label>
                    <input type="text" name="option_d[${questionIndex}]" class="w-full form-control-premium p-1.5 text-2xs" placeholder="Option D" required>
                </div>
            </div>
            
            <div>
                <label class="block text-3xs text-slate-400 mb-0.5">Correct Option</label>
                <select name="correct_option[${questionIndex}]" class="w-fit form-control-premium py-1 px-2 text-3xs">
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
        `;

        // Delete button listener
        card.querySelector('.delete-q-btn').addEventListener('click', () => {
            card.remove();
        });

        qContainer.appendChild(card);
        questionIndex++;
        
        // Scroll to the bottom of the container
        qContainer.scrollTop = qContainer.scrollHeight;
    }

    // Add first question on load
    createQuestionCard();

    addQBtn.addEventListener('click', createQuestionCard);
});
</script>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
