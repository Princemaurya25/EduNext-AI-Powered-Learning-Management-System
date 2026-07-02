<!-- Floating Chatbot Widget (Only rendered for logged in students and teachers) -->
<?php if (isLoggedIn()): ?>
    <!-- Bubble -->
    <div id="chatbot-bubble" class="chatbot-bubble animate-bounce" title="Ask EduNext AI Doubt Solver">
        <i class="fas fa-robot"></i>
    </div>

    <!-- Chat Window Container -->
    <div id="chatbot-window" class="chatbot-window glass-card">
        <div class="chat-header">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-robot"></i>
                <div>
                    <h6 class="mb-0 fw-bold">EduNext AI Tutor</h6>
                    <small class="text-xs opacity-75">Doubt Solver Engine</small>
                </div>
            </div>
            <button id="close-chat-btn" class="btn text-white p-0 border-0"><i class="fas fa-times"></i></button>
        </div>
        
        <div id="chat-messages" class="chat-messages">
            <div class="chat-msg bot">
                Hello! I am your <strong>EduNext AI Doubt Solver</strong>. 🤖<br>
                Ask me any programming questions, syntax problems, or session questions!
            </div>
        </div>

        <div class="chat-input-area">
            <input type="text" id="chat-user-input" placeholder="Type your doubt here..." autocomplete="off">
            <button id="send-chat-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
<?php endif; ?>

<!-- Footer Script Imports -->
<!-- jQuery CDN (required by task details) -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Bootstrap 5 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core main.js -->
<script src="<?= asset('js/main.js') ?>"></script>
<!-- Chat widget.js -->
<script src="<?= asset('js/chat.js') ?>"></script>

<?php if (strpos($_SERVER['REQUEST_URI'], 'quiz/take') !== false): ?>
    <!-- Timed quiz timer.js -->
    <script src="<?= asset('js/quiz.js') ?>"></script>
<?php endif; ?>

</body>
</html>
