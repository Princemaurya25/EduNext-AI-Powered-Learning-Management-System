document.addEventListener('DOMContentLoaded', () => {
    // 1. Dark Mode Persistent Toggler
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const htmlRoot = document.documentElement;

    // Check saved theme or default to system preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        htmlRoot.classList.add('dark-mode');
        updateToggleButton(true);
    } else if (savedTheme === 'light') {
        htmlRoot.classList.remove('dark-mode');
        updateToggleButton(false);
    } else {
        // System preference default
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (prefersDark) {
            htmlRoot.classList.add('dark-mode');
            updateToggleButton(true);
        } else {
            updateToggleButton(false);
        }
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const isDarkNow = htmlRoot.classList.toggle('dark-mode');
            localStorage.setItem('theme', isDarkNow ? 'dark' : 'light');
            updateToggleButton(isDarkNow);
        });
    }

    function updateToggleButton(isDark) {
        if (!themeToggleBtn) return;
        if (isDark) {
            themeToggleBtn.innerHTML = '<i class="fas fa-sun"></i> Light Mode';
            themeToggleBtn.classList.remove('btn-outline-dark');
            themeToggleBtn.classList.add('btn-outline-light');
        } else {
            themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i> Dark Mode';
            themeToggleBtn.classList.remove('btn-outline-light');
            themeToggleBtn.classList.add('btn-outline-dark');
        }
    }

    // 2. Clear Notifications via AJAX
    const clearNotifBtn = document.getElementById('clear-notifications');
    const notifBadge = document.getElementById('notification-badge');
    const notifList = document.getElementById('notification-list');

    if (clearNotifBtn) {
        clearNotifBtn.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Call AJAX
            fetch(`${window.location.origin}/EduNext-AI/api/notifications.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (notifBadge) {
                        notifBadge.style.display = 'none';
                    }
                    if (notifList) {
                        notifList.innerHTML = '<li class="p-3 text-center text-muted">No new alerts.</li>';
                    }
                    // Optional alert message
                }
            })
            .catch(err => console.error('Error clearing notifications:', err));
        });
    }

    // Auto-dismiss standard bootstrap alerts
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            // Check if bootstrap is active to close nicely
            if (typeof bootstrap !== 'undefined') {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                alert.style.display = 'none';
            }
        }, 5000);
    });
});
