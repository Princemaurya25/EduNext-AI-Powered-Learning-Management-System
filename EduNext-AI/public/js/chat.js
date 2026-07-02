// AI Chatbot doubt-solving widget
document.addEventListener('DOMContentLoaded', () => {
    const chatbotBubble = document.getElementById('chatbot-bubble');
    const chatbotWindow = document.getElementById('chatbot-window');
    const closeChatBtn = document.getElementById('close-chat-btn');
    const chatInput = document.getElementById('chat-user-input');
    const sendChatBtn = document.getElementById('send-chat-btn');
    const chatMessages = document.getElementById('chat-messages');

    if (!chatbotBubble || !chatbotWindow) return;

    // Toggle Chat Window
    chatbotBubble.addEventListener('click', () => {
        const isHidden = getComputedStyle(chatbotWindow).display === 'none';
        chatbotWindow.style.display = isHidden ? 'flex' : 'none';
        if (isHidden) {
            chatInput.focus();
            scrollToBottom();
        }
    });

    closeChatBtn.addEventListener('click', () => {
        chatbotWindow.style.display = 'none';
    });

    // Send messages on button click
    sendChatBtn.addEventListener('click', sendMessage);

    // Send messages on Enter key
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    function sendMessage() {
        const query = chatInput.value.trim();
        if (empty(query)) return;

        // Display user message
        appendMessage('user', query);
        chatInput.value = '';

        // Add typing indicator
        const typingIndicator = appendTypingIndicator();
        scrollToBottom();

        // AJAX POST Request to Chatbot API
        fetch(`${window.location.origin}/EduNext-AI/api/chatbot.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: query })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('API request failed');
            }
            return response.json();
        })
        .then(data => {
            // Remove typing indicator
            typingIndicator.remove();

            // Format markdown to HTML helper
            const formattedReply = parseMarkdown(data.reply);
            appendMessage('bot', formattedReply, true);
            scrollToBottom();
        })
        .catch(err => {
            typingIndicator.remove();
            appendMessage('bot', 'Sorry, I encountered an issue connecting to my intelligence base. Please try again in a moment.');
            scrollToBottom();
            console.error('Chatbot error:', err);
        });
    }

    function appendMessage(sender, text, isHTML = false) {
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('chat-msg', sender);
        
        if (isHTML) {
            msgDiv.innerHTML = text;
        } else {
            msgDiv.textContent = text;
        }
        
        chatMessages.appendChild(msgDiv);
        return msgDiv;
    }

    function appendTypingIndicator() {
        const indicatorDiv = document.createElement('div');
        indicatorDiv.classList.add('chat-msg', 'bot', 'text-muted');
        indicatorDiv.innerHTML = 'EduNext Tutor is typing <span class="spinner-grow spinner-grow-sm mx-1" role="status"></span>';
        chatMessages.appendChild(indicatorDiv);
        return indicatorDiv;
    }

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function empty(val) {
        return val === undefined || val === null || val.length === 0;
    }

    /**
     * Simplified Markdown to HTML Parser
     */
    function parseMarkdown(mdText) {
        let html = mdText;

        // Parse code blocks (```php ... ```)
        html = html.replace(/```([a-z]*)\n([\s\S]*?)\n```/g, (match, lang, code) => {
            return `<pre class="bg-dark text-white p-2 rounded my-2" style="font-size: 12px; overflow-x:auto;"><code>${escapeHTML(code)}</code></pre>`;
        });

        // Parse inline code (`code`)
        html = html.replace(/`([^`]+)`/g, '<code class="bg-light text-danger p-1 rounded">$1</code>');

        // Parse bold (**text**)
        html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');

        // Parse bullet points (* text or - text)
        html = html.replace(/^\*\s+(.+)$/gm, '<li>$1</li>');
        html = html.replace(/^\-\s+(.+)$/gm, '<li>$1</li>');
        
        // Wrap <li> elements in <ul>
        html = html.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');

        // Line breaks
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    function escapeHTML(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
});
