<?php
require_once __DIR__ . '/layouts/header.php';
?>

<div class="min-h-screen bg-slate-50 dark:bg-[#080c14] flex flex-col justify-center items-center p-6 text-center">
    <div class="max-w-md w-full glass-card p-8 border border-slate-100 dark:border-slate-800 space-y-6">
        
        <div class="text-center space-y-2">
            <div class="h-16 w-16 bg-red-500/10 text-red-500 rounded-full flex items-center justify-center text-3xl mx-auto animate-pulse">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-800 dark:text-white mt-4">Something Went Wrong</h2>
            <p class="text-xs text-slate-400">Security & Navigation Check</p>
        </div>

        <div class="p-4 bg-red-50/50 dark:bg-red-950/10 border border-red-500/10 rounded-2xl">
            <p class="text-sm font-semibold text-red-800 dark:text-red-400 mb-0">
                <?= e($message ?? 'The page you requested was not found or is restricted.') ?>
            </p>
        </div>

        <div class="flex flex-col gap-2.5">
            <a href="<?= APP_URL ?>/dashboard" class="btn-primary-premium py-2.5 font-bold text-center block text-decoration-none shadow-md">
                <i class="fas fa-home mr-1"></i> Go to Dashboard
            </a>
            <a href="javascript:history.back();" class="text-xs text-slate-400 hover:text-indigo-500 font-bold no-underline transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Return to Previous Page
            </a>
        </div>

    </div>
</div>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>
