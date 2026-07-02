// Quiz Timer Module
document.addEventListener('DOMContentLoaded', () => {
    const timerDisplay = document.getElementById('quiz-timer-display');
    const quizForm = document.getElementById('quiz-submit-form');
    
    if (!timerDisplay || !quizForm) return;

    // Retrieve initial duration in minutes
    const durationMinutes = parseInt(timerDisplay.dataset.duration) || 15;
    let totalSeconds = durationMinutes * 60;

    // Format and display helper
    function updateDisplay() {
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        
        const displayMin = minutes < 10 ? '0' + minutes : minutes;
        const displaySec = seconds < 10 ? '0' + seconds : seconds;
        
        timerDisplay.textContent = `${displayMin}:${displaySec}`;

        // Change timer color to red when running low (less than 1 minute)
        if (totalSeconds < 60) {
            timerDisplay.classList.remove('bg-light', 'text-dark', 'bg-dark', 'text-white');
            timerDisplay.classList.add('bg-danger', 'text-white', 'fw-bold');
        }
    }

    // Initialize display
    updateDisplay();

    // Timer Countdown Loop
    const timerInterval = setInterval(() => {
        totalSeconds--;
        updateDisplay();

        if (totalSeconds <= 0) {
            clearInterval(timerInterval);
            handleQuizTimeout();
        }
    }, 1000);

    // Prevent navigation away warning (optional, but professional)
    let formSubmitted = false;
    quizForm.addEventListener('submit', () => {
        formSubmitted = true;
        clearInterval(timerInterval);
    });

    window.addEventListener('beforeunload', (e) => {
        if (!formSubmitted) {
            e.preventDefault();
            e.returnValue = 'Are you sure you want to leave? Your progress in this quiz will be lost.';
        }
    });

    // Auto submit handler on timeout
    function handleQuizTimeout() {
        formSubmitted = true;
        
        // Alert the student
        alert("Time is up! Your quiz will now be submitted automatically.");
        
        // Disable form controls to prevent editing
        const inputs = quizForm.querySelectorAll('input[type="radio"]');
        inputs.forEach(input => input.disabled = true);

        // Submit form
        quizForm.submit();
    }
});
