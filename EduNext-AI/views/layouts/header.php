<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) . ' - ' . APP_NAME : APP_NAME ?></title>
    
    <!-- Meta tags for SEO -->
    <meta name="description" content="EduNext AI is a premium Learning Management System featuring timed quizzes, file uploads, student progress tracking, automated certificates, and doubt-solving AI assistant.">
    <meta name="robots" content="index, follow">

    <!-- Tailwind CSS (Play CDN for modern utilities and flexible alignment) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Matches our dark mode system
            theme: {
                extend: {
                    colors: {
                        indigoPremium: '#4f46e5',
                        accentPremium: '#8b5cf6',
                    }
                }
            }
        }
    </script>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    
    <!-- Google Chart.js (for gorgeous visual analytics dashboard reports) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Check stored theme cookie/storage to avoid flash screen load -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark-mode');
                document.documentElement.classList.add('dark'); // For Tailwind
            } else {
                document.documentElement.classList.remove('dark-mode');
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="bg-[#f8fafc] text-[#0f172a] transition-colors duration-300 dark:bg-[#080c14] dark:text-[#f1f5f9]">
