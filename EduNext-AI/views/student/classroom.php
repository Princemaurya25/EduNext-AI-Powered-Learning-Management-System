<?php
ob_start();

// Find active lesson (default to first sorted lesson)
$activeLessonId = (int)($_GET['lesson'] ?? 0);
$activeLesson = null;
if (!empty($lessons)) {
    foreach ($lessons as $l) {
        if ($activeLessonId === (int)$l['id']) {
            $activeLesson = $l;
            break;
        }
    }
    if (!$activeLesson) {
        $activeLesson = $lessons[0];
    }
}
?>

<div class="space-y-6">
    <!-- Progress Bar Banner -->
    <div class="glass-card p-4 border border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h5 class="font-extrabold text-slate-800 dark:text-slate-200 mb-0"><?= e($course['title']) ?></h5>
            <small class="text-slate-400">Enrolled Study Classroom</small>
        </div>
        <div class="w-full sm:w-64 space-y-1">
            <div class="flex justify-between items-center text-xs font-semibold text-slate-500">
                <span>Course Progress</span>
                <span id="classroom-progress-num" class="text-indigo-600 dark:text-indigo-400"><?= e($enrollment['progress_percent'] ?? 0) ?>%</span>
            </div>
            <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                <div id="classroom-progress-bar" class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: <?= (int)($enrollment['progress_percent'] ?? 0) ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Classroom split layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Course Syllabus Checklist Accordion -->
        <div class="glass-card p-4 border border-slate-100 dark:border-slate-800 h-fit space-y-4">
            <h6 class="font-bold text-xs text-slate-400 uppercase tracking-wider mb-2">Course Syllabus Outline</h6>
            
            <div class="space-y-2">
                <!-- Lessons Checklist -->
                <div class="space-y-1">
                    <span class="text-2xs font-bold text-slate-500 block mb-1">Study Material</span>
                    <?php if (!empty($lessons)): ?>
                        <?php foreach ($lessons as $index => $ls): ?>
                            <?php 
                            $isDone = in_array($ls['id'], $completedLessonIds); 
                            $isActive = $activeLesson && $activeLesson['id'] == $ls['id'];
                            ?>
                            <div class="p-2.5 rounded-xl border flex items-center justify-between gap-3 text-xs transition-all 
                                <?= $isActive ? 'bg-indigo-50/50 border-indigo-500/20 text-indigo-700 dark:bg-indigo-950/20 dark:border-indigo-500/30' : 'bg-slate-50 border-slate-100 dark:bg-slate-900/60 dark:border-slate-800' ?>">
                                <div class="flex items-center gap-2 min-w-0">
                                    <input type="checkbox" class="lesson-complete-checkbox text-indigo-500 focus:ring-0 rounded" data-lesson-id="<?= $ls['id'] ?>" <?= $isDone ? 'checked' : '' ?>>
                                    <a href="?lesson=<?= $ls['id'] ?>" class="font-bold truncate text-slate-700 dark:text-slate-200 hover:text-indigo-500 no-underline"><?= $index + 1 ?>. <?= e($ls['title']) ?></a>
                                </div>
                                <?php if ($ls['video_url']): ?>
                                    <i class="fas fa-video text-slate-400 text-3xs" title="Video lesson"></i>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-3xs text-slate-400">No lessons available.</p>
                    <?php endif; ?>
                </div>

                <!-- Quizzes -->
                <div class="space-y-1 pt-2">
                    <span class="text-2xs font-bold text-slate-500 block mb-1">Assessments & Quizzes</span>
                    <?php if (!empty($quizzes)): ?>
                        <?php foreach ($quizzes as $qz): ?>
                            <?php 
                            $qzState = $quizStates[$qz['id']] ?? ['passed' => false, 'best_score' => null];
                            ?>
                            <div class="p-2.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800 rounded-xl flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold text-slate-700 dark:text-slate-200 block"><?= e($qz['title']) ?></span>
                                    <span class="text-3xs text-slate-400"><i class="far fa-clock"></i> <?= e($qz['duration_minutes']) ?> mins</span>
                                </div>
                                <?php if ($qzState['passed']): ?>
                                    <span class="text-emerald-500 text-xs font-bold shrink-0"><i class="fas fa-check-circle"></i> <?= $qzState['best_score'] ?>%</span>
                                <?php else: ?>
                                    <a href="<?= APP_URL ?>/quiz/take/<?= $qz['id'] ?>" class="btn btn-2xs bg-indigo-50 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400 hover:bg-indigo-500 hover:text-white rounded-lg py-1 px-2 font-bold no-underline text-3xs">Start</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-3xs text-slate-400">No quizzes designed.</p>
                    <?php endif; ?>
                </div>

                <!-- Coursework Assignments -->
                <div class="space-y-1 pt-2">
                    <span class="text-2xs font-bold text-slate-500 block mb-1">Coursework Assignments</span>
                    <?php if (!empty($assignments)): ?>
                        <?php foreach ($assignments as $as): ?>
                            <?php $sub = $submissions[$as['id']] ?? null; ?>
                            <div class="p-2.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800 rounded-xl text-xs space-y-2">
                                <div class="flex justify-between items-start">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 block truncate w-36"><?= e($as['title']) ?></span>
                                    <?php if ($sub && $sub['grade'] !== null): ?>
                                        <span class="text-emerald-500 text-3xs font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded-full"><i class="fas fa-marker mr-1"></i> <?= $sub['grade'] ?>/100</span>
                                    <?php elseif ($sub): ?>
                                        <span class="text-amber-500 text-3xs font-bold bg-amber-500/10 px-1.5 py-0.5 rounded-full">Grading...</span>
                                    <?php else: ?>
                                        <span class="text-rose-500 text-3xs font-bold bg-rose-500/10 px-1.5 py-0.5 rounded-full">Pending</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex justify-between items-center text-3xs text-slate-400">
                                    <span>Due: <?= date('M d, H:i', strtotime($as['due_date'])) ?></span>
                                    <button class="text-indigo-500 hover:text-indigo-700 font-semibold cursor-pointer" data-bs-toggle="modal" data-bs-target="#assignmentModal<?= $as['id'] ?>">View details</button>
                                </div>
                            </div>

                            <!-- Assignment Submission Modal -->
                            <div class="modal fade" id="assignmentModal<?= $as['id'] ?>" tabindex="-1" aria-labelledby="assignmentModalLabel<?= $as['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-2xl overflow-hidden shadow-2xl dark:bg-[#101726]">
                                        <div class="modal-header bg-indigo-600 text-white p-4 border-0">
                                            <h5 class="modal-title font-bold" id="assignmentModalLabel<?= $as['id'] ?>"><?= e($as['title']) ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4 space-y-4 text-start">
                                            <div>
                                                <small class="text-slate-400 font-bold block mb-1">Instructions:</small>
                                                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed"><?= nl2br(e($as['description'])) ?></p>
                                            </div>

                                            <?php if ($as['file_path']): ?>
                                                <div class="flex items-center gap-2">
                                                    <i class="far fa-file-pdf text-red-500 text-sm"></i>
                                                    <a href="<?= asset('uploads/' . $as['file_path']) ?>" download class="text-xs text-indigo-500 hover:text-indigo-700 no-underline font-semibold">Download reference details PDF</a>
                                                </div>
                                            <?php endif; ?>

                                            <hr class="border-slate-100 dark:border-slate-800">

                                            <!-- Graded state feedback -->
                                            <?php if ($sub && $sub['grade'] !== null): ?>
                                                <div class="p-3 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-500/10 rounded-2xl space-y-2">
                                                    <h6 class="text-xs font-bold text-emerald-800 dark:text-emerald-400 mb-0"><i class="fas fa-check-circle mr-1"></i> Graded successfully</h6>
                                                    <p class="text-xs text-slate-600 dark:text-slate-300 mb-0">Grade scored: <strong><?= $sub['grade'] ?> / 100</strong></p>
                                                    <?php if ($sub['feedback']): ?>
                                                        <p class="text-3xs text-slate-400 mt-1 italic">Feedback: "<?= e($sub['feedback']) ?>"</p>
                                                    <?php endif; ?>
                                                </div>
                                            <?php elseif ($sub): ?>
                                                <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 text-center">
                                                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400"><i class="fas fa-clock mr-1 animate-pulse"></i> Your solution has been submitted. Grading in progress.</span>
                                                </div>
                                            <?php else: ?>
                                                <!-- Submission Form -->
                                                <form action="<?= APP_URL ?>/assignment/submit" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                    <input type="hidden" name="assignment_id" value="<?= $as['id'] ?>">
                                                    
                                                    <div>
                                                        <label for="submission_file<?= $as['id'] ?>" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Upload Work File (PDF or Zip)</label>
                                                        <input type="file" name="submission_file" id="submission_file<?= $as['id'] ?>" class="w-full form-control-premium" accept="application/pdf,application/zip" required>
                                                    </div>

                                                    <div>
                                                        <label for="submission_text<?= $as['id'] ?>" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Submission Notes (Optional)</label>
                                                        <textarea name="submission_text" id="submission_text<?= $as['id'] ?>" rows="3" class="w-full form-control-premium text-xs" placeholder="Add details or comments for grading..."></textarea>
                                                    </div>

                                                    <button type="submit" class="w-full btn-primary-premium flex items-center justify-center gap-2">
                                                        <i class="fas fa-paper-plane"></i>
                                                        <span>Submit Assignment</span>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-3xs text-slate-400">No homework assigned.</p>
                    <?php endif; ?>
                </div>

                <!-- Certificate Section -->
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800" id="certificate-status-box">
                    <?php if ($certificate): ?>
                        <div class="p-3 bg-indigo-500/10 border border-indigo-500/30 rounded-xl text-center space-y-2">
                            <i class="fas fa-award text-indigo-500 text-2xl animate-pulse"></i>
                            <h6 class="text-xs font-bold text-slate-800 dark:text-slate-200 mb-0">Certificate Unlocked!</h6>
                            <a href="<?= APP_URL ?>/student/certificate.php?code=<?= e($certificate['certificate_code']) ?>" target="_blank" class="w-full py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 rounded-lg text-2xs font-bold block text-decoration-none">View Certificate</a>
                        </div>
                    <?php else: ?>
                        <div class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-xl text-center" id="cert-locked-message">
                            <i class="fas fa-lock text-slate-400 text-lg mb-1 block"></i>
                            <span class="text-3xs text-slate-400 font-semibold block">Complete 100% of study lessons to unlock certificate badge.</span>
                        </div>
                        <div class="p-3 bg-indigo-500/10 border border-indigo-500/30 rounded-xl text-center space-y-2 hidden" id="cert-unlocked-message">
                            <i class="fas fa-award text-indigo-500 text-2xl animate-pulse"></i>
                            <h6 class="text-xs font-bold text-slate-800 dark:text-slate-200 mb-0">Certificate Unlocked!</h6>
                            <a href="#" id="cert-link-dynamic" target="_blank" class="w-full py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 rounded-lg text-2xs font-bold block text-decoration-none">View Certificate</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Main Learning material player screen -->
        <div class="lg:col-span-2 space-y-6">
            <?php if ($activeLesson): ?>
                <div class="glass-card p-6 border border-slate-100 dark:border-slate-800 space-y-6">
                    <div>
                        <h4 class="text-xl font-bold text-slate-800 dark:text-slate-200 mb-1"><?= e($activeLesson['title']) ?></h4>
                        <p class="text-3xs text-slate-400">EduNext Study Workspace</p>
                    </div>

                    <!-- 1. Video Player Segment -->
                    <?php if ($activeLesson['video_url']): ?>
                        <div class="rounded-2xl overflow-hidden bg-black aspect-video border border-slate-200 dark:border-slate-800">
                            <?php if (filter_var($activeLesson['video_url'], FILTER_VALIDATE_URL) && (strpos($activeLesson['video_url'], 'youtube.com') !== false || strpos($activeLesson['video_url'], 'youtu.be') !== false)): ?>
                                <!-- YouTube Embed IFrame -->
                                <?php 
                                $ytId = '';
                                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $activeLesson['video_url'], $match)) {
                                    $ytId = $match[1];
                                }
                                ?>
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/<?= $ytId ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <?php else: ?>
                                <!-- Local HTML5 Video Player -->
                                <video class="w-full h-full" controls preload="metadata">
                                    <source src="<?= asset('uploads/' . $activeLesson['video_url']) ?>" type="video/mp4">
                                    Your browser does not support HTML5 video streaming.
                                </video>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- 2. Text Material and PDFs Notes Accordion -->
                    <div class="space-y-4">
                        <?php if ($activeLesson['content']): ?>
                            <div class="prose dark:prose-invert max-w-none text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                <?= nl2br(e($activeLesson['content'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($activeLesson['pdf_path']): ?>
                            <div class="p-3 bg-indigo-50/50 dark:bg-indigo-950/10 border border-indigo-500/10 rounded-2xl flex items-center justify-between gap-4">
                                <div class="flex items-center gap-2">
                                    <i class="far fa-file-pdf text-red-500 text-lg"></i>
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block">Lesson Notes & Guidelines</span>
                                        <span class="text-3xs text-slate-400">PDF study handbook file</span>
                                    </div>
                                </div>
                                <a href="<?= asset('uploads/' . $activeLesson['pdf_path']) ?>" download class="btn btn-sm btn-outline-indigo border border-indigo-500 text-indigo-500 hover:bg-indigo-500 hover:text-white rounded-xl py-1 px-3 text-xs font-bold">
                                    <i class="fas fa-download mr-1"></i> Download PDF
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="glass-card p-12 text-center text-slate-400">
                    <i class="fas fa-graduation-cap text-4xl text-slate-300 dark:text-slate-700 mb-2"></i>
                    <h6>No Study material exists in this syllabus yet.</h6>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- AJAX toggle completions scripts -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const checkboxes = document.querySelectorAll('.lesson-complete-checkbox');
    const progressBar = document.getElementById('classroom-progress-bar');
    const progressNum = document.getElementById('classroom-progress-num');

    checkboxes.forEach(box => {
        box.addEventListener('change', () => {
            const lessonId = box.dataset.lessonId;
            const completed = box.checked;

            // Fetch AJAX Completion
            fetch(`${window.location.origin}/EduNext-AI/lesson/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    lesson_id: lessonId,
                    completed: completed
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Completion status sync failed');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Update progress metrics
                    if (progressBar) {
                        progressBar.style.width = data.progress + '%';
                    }
                    if (progressNum) {
                        progressNum.textContent = data.progress + '%';
                    }

                    // Certificate dynamic unlock reveal
                    if (data.certificate_unlocked) {
                        const certLocked = document.getElementById('cert-locked-message');
                        const certUnlocked = document.getElementById('cert-unlocked-message');
                        const certLink = document.getElementById('cert-link-dynamic');

                        if (certLocked) certLocked.style.display = 'none';
                        if (certUnlocked) {
                            certUnlocked.classList.remove('hidden');
                            certUnlocked.style.display = 'block';
                        }
                        if (certLink) {
                            certLink.href = `${window.location.origin}/EduNext-AI/student/certificate.php?code=${data.certificate_code}`;
                        }
                        alert("Congratulations! You completed the course and unlocked your Certificate of Completion!");
                    }
                }
            })
            .catch(err => {
                // Revert state on error
                box.checked = !completed;
                console.error('Error toggling completion status:', err);
            });
        });
    });
});
</script>

<?php
$yield = ob_get_clean();
require_once dirname(__DIR__) . '/layouts/dashboard_layout.php';
?>
