<?php
ob_start();
?>

<div class="space-y-6">
    <!-- Action Bar -->
    <div class="flex justify-between items-center bg-white dark:bg-[#101726] p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-0">Welcome back, <?= e($_SESSION['user_name']) ?>!</h5>
            <p class="text-xs text-slate-400 mb-0">Manage course files, grade student submissions, and write quiz assessments.</p>
        </div>
        <a href="<?= APP_URL ?>/course/create" class="btn-primary-premium flex items-center gap-2 text-decoration-none">
            <i class="fas fa-plus"></i>
            <span>Create Course</span>
        </a>
    </div>

    <!-- Quick Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Courses Taught -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-indigo-500/10 text-indigo-500 dark:bg-indigo-500/20 dark:text-indigo-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">My Courses</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['courses']) ?></h3>
            </div>
        </div>

        <!-- Student Enrollments -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-emerald-500/10 text-emerald-500 dark:bg-emerald-500/20 dark:text-emerald-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Students</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['students']) ?></h3>
            </div>
        </div>

        <!-- Pending Submissions -->
        <div class="glass-card p-5 flex items-center gap-4 border border-slate-100 dark:border-slate-800">
            <div class="h-12 w-12 bg-amber-500/10 text-amber-500 dark:bg-amber-500/20 dark:text-amber-400 rounded-xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-file-invoice text-2xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Pending Grading</span>
                <h3 class="text-2xl font-black mb-0 mt-0.5 text-slate-800 dark:text-white"><?= e($metrics['pending_grades']) ?></h3>
            </div>
        </div>
    </div>

    <!-- Active Courses Grid -->
    <div>
        <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Active Course Manager</h5>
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

    <!-- Pending Homework Submissions Grading Table -->
    <div class="glass-card p-6 border border-slate-100 dark:border-slate-800">
        <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Pending Student Submissions</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle dark:table-dark table-borderless mb-0">
                <thead>
                    <tr class="text-slate-400 text-xs font-semibold border-b border-slate-100 dark:border-slate-800">
                        <th class="pb-3">Student</th>
                        <th class="pb-3">Course / Assignment</th>
                        <th class="pb-3">Submitted File</th>
                        <th class="pb-3">Submitted Date</th>
                        <th class="pb-3 text-end">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php if (!empty($pending_submissions)): ?>
                        <?php foreach ($pending_submissions as $ps): ?>
                            <tr class="border-b border-slate-50 dark:border-slate-900/60 last:border-0">
                                <td class="py-3 font-bold text-slate-800 dark:text-slate-200"><?= e($ps['student_name']) ?></td>
                                <td class="py-3">
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs"><?= e($ps['course_title']) ?></span>
                                    <span class="text-slate-400 text-2xs block"><?= e($ps['assignment_title']) ?></span>
                                </td>
                                <td class="py-3">
                                    <a href="<?= asset('uploads/' . $ps['submitted_file']) ?>" download class="text-indigo-500 hover:text-indigo-700 no-underline text-xs flex items-center gap-1">
                                        <i class="far fa-file-pdf"></i> Download File
                                    </a>
                                </td>
                                <td class="py-3 text-slate-400 text-xs"><?= date('M d, Y H:i', strtotime($ps['submitted_at'])) ?></td>
                                <td class="py-3 text-end">
                                    <button class="btn btn-sm btn-outline-indigo border border-indigo-500 text-indigo-500 hover:bg-indigo-500 hover:text-white rounded-lg font-bold" data-bs-toggle="modal" data-bs-target="#gradeModal<?= $ps['id'] ?>">
                                        <i class="fas fa-marker mr-1"></i> Grade
                                    </button>

                                    <!-- Grading Modal -->
                                    <div class="modal fade text-start" id="gradeModal<?= $ps['id'] ?>" tabindex="-1" aria-labelledby="gradeModalLabel<?= $ps['id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 rounded-2xl overflow-hidden shadow-2xl dark:bg-[#101726]">
                                                <div class="modal-header bg-indigo-600 border-0 text-white p-4">
                                                    <h5 class="modal-title font-bold" id="gradeModalLabel<?= $ps['id'] ?>">Grade Assignment Submission</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="<?= APP_URL ?>/assignment/grade" method="POST">
                                                    <input type="hidden" name="submission_id" value="<?= $ps['id'] ?>">
                                                    <div class="modal-body p-4 space-y-4">
                                                        <div class="text-xs text-slate-400">
                                                            <p class="mb-1"><strong>Student Name:</strong> <?= e($ps['student_name']) ?></p>
                                                            <p class="mb-0"><strong>Assignment:</strong> <?= e($ps['assignment_title']) ?></p>
                                                        </div>
                                                        
                                                        <?php if (!empty($ps['submission_text'])): ?>
                                                            <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-100 dark:border-slate-800">
                                                                <small class="text-slate-400 block font-bold mb-1">Student Notes:</small>
                                                                <p class="text-xs mb-0 text-slate-600 dark:text-slate-300 italic"><?= nl2br(e($ps['submission_text'])) ?></p>
                                                            </div>
                                                        <?php endif; ?>

                                                        <div>
                                                            <label for="grade<?= $ps['id'] ?>" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Enter Grade (0-100)</label>
                                                            <input type="number" name="grade" id="grade<?= $ps['id'] ?>" class="w-full form-control-premium" min="0" max="100" placeholder="e.g. 85" required>
                                                        </div>

                                                        <div>
                                                            <label for="feedback<?= $ps['id'] ?>" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Feedback Comments</label>
                                                            <textarea name="feedback" id="feedback<?= $ps['id'] ?>" rows="3" class="w-full form-control-premium" placeholder="Write feedback comments for the student..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800 p-3 flex justify-end gap-2">
                                                        <button type="button" class="btn text-slate-400 font-semibold" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn-primary-premium">Submit Grade</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-slate-400">No pending submissions found. Great job!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
