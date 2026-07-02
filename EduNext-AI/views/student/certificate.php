<?php
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="min-h-screen bg-slate-100 dark:bg-[#080c14] py-12 px-4 flex flex-col items-center justify-center">
    
    <!-- Controls (Hidden on print) -->
    <div class="w-full max-w-3xl flex justify-between items-center mb-6 no-print-btn">
        <a href="<?= APP_URL ?>/dashboard" class="btn btn-outline-dark dark:border-slate-800 dark:text-slate-200 rounded-xl px-4 py-2 text-xs font-bold transition-all no-underline">
            <i class="fas fa-chevron-left mr-1"></i> Back to Dashboard
        </a>
        <button onclick="window.print();" class="btn-primary-premium flex items-center gap-2">
            <i class="fas fa-print"></i>
            <span>Print / Save as PDF</span>
        </button>
    </div>

    <!-- Printable Certificate Area -->
    <div class="print-area w-full max-w-4xl bg-white p-12 border-[16px] border-double border-indigo-600 rounded-2xl shadow-2xl relative text-center text-[#1e293b]">
        <!-- Watermark Background (SVG Vector logo) -->
        <div class="absolute inset-0 opacity-5 pointer-events-none flex items-center justify-center">
            <i class="fas fa-graduation-cap text-[300px] text-indigo-600"></i>
        </div>

        <!-- Certificate Content -->
        <div class="space-y-6 relative z-10">
            <!-- Header Logo -->
            <div class="flex justify-center mb-4">
                <div class="h-14 w-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-indigo-500/30">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
            
            <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">EduNext AI Certificate of Achievement</span>
            
            <h1 class="font-serif text-4xl sm:text-5xl font-black text-slate-800 my-4">Certificate of Completion</h1>
            
            <p class="text-sm font-medium text-slate-400 italic">This document certifies that</p>
            
            <h2 class="text-3xl font-black font-serif text-slate-900 border-b-2 border-slate-200 pb-2 w-fit mx-auto min-w-[300px]">
                <?= e($certificate['student_name']) ?>
            </h2>
            
            <p class="text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                has successfully fulfilled all requirements, completed 100% of syllabus lessons, solved doubt challenges, and passed exam assessments for the course:
            </p>
            
            <h3 class="text-xl sm:text-2xl font-extrabold text-indigo-600 my-2">
                <?= e($certificate['course_title']) ?>
            </h3>

            <p class="text-xs text-slate-400">
                awarded on this day, <strong><?= date('F d, Y', strtotime($certificate['issued_at'])) ?></strong>.
            </p>

            <!-- Bottom metadata and signatures -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-10 mt-6 border-t border-slate-100">
                <!-- Verifier Code -->
                <div class="text-center sm:text-left flex flex-col justify-end space-y-1">
                    <span class="text-3xs text-slate-400 font-bold uppercase tracking-wider">Verification Code</span>
                    <span class="text-xs font-mono font-bold text-slate-800"><?= e($certificate['certificate_code']) ?></span>
                    <span class="text-4xs text-slate-400">Verify at: edunext-ai/verify</span>
                </div>

                <!-- Gold Medal -->
                <div class="flex items-center justify-center">
                    <div class="h-16 w-16 bg-amber-500/10 border-4 border-amber-500 rounded-full flex items-center justify-center text-amber-500 text-3xl shadow-sm">
                        <i class="fas fa-award"></i>
                    </div>
                </div>

                <!-- Instructor signature -->
                <div class="text-center sm:text-right flex flex-col justify-end space-y-1">
                    <span class="font-serif italic text-base text-slate-800 border-b border-slate-200 pb-1 w-fit ml-auto min-w-[150px]"><?= e($certificate['teacher_name']) ?></span>
                    <span class="text-3xs text-slate-400 font-bold uppercase tracking-wider block">Course Instructor</span>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Clean styles for print mode */
@media print {
    body {
        background-color: #ffffff !important;
    }
    .no-print-btn, header, aside, #chatbot-bubble, #chatbot-window {
        display: none !important;
    }
    .print-area {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%) scale(0.9);
        width: 100%;
        max-width: 100%;
        border: 10px double #4f46e5 !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 40px !important;
    }
}
</style>

<?php
require_once dirname(__DIR__) . '/layouts/footer.php';
?>
