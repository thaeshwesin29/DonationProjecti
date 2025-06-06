<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Charity Assistant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Laravel CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
    /* Chatbot styles */
    .chatbot-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 350px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        font-family: 'Segoe UI', system-ui, sans-serif;
        overflow: hidden;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }

    .chatbot-container.active {
        transform: translateY(0);
        opacity: 1;
    }

    .chatbot-header {
        background: #4f46e5;
        color: white;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
    }

    .chatbot-avatar {
        width: 32px;
        height: 32px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chatbot-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .chatbot-close-btn {
        position: absolute;
        right: 15px;
        background: transparent;
        border: none;
        color: white;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.2s;
    }

    .chatbot-close-btn:hover {
        opacity: 1;
    }

    .chat-messages {
        height: 300px;
        overflow-y: auto;
        padding: 15px;
        background: #f9fafb;
        scroll-behavior: smooth;
    }

    .chat-message {
        margin-bottom: 15px;
        max-width: 80%;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bot-message {
        align-self: flex-start;
    }

    .user-message {
        margin-left: auto;
        align-self: flex-end;
    }

    .message-content {
        padding: 10px 15px;
        border-radius: 18px;
        line-height: 1.4;
        position: relative;
    }

    .bot-message .message-content {
        background: white;
        color: #1f2937;
        border: 1px solid #e5e7eb;
        border-bottom-left-radius: 4px;
    }

    .user-message .message-content {
        background: #4f46e5;
        color: white;
        border-bottom-right-radius: 4px;
    }

    .message-time {
        font-size: 0.7rem;
        color: #6b7280;
        margin-top: 4px;
        text-align: right;
    }

    .chat-input-container {
        display: flex;
        padding: 12px;
        background: white;
        border-top: 1px solid #e5e7eb;
        align-items: flex-end;
    }

    .chat-input {
        flex-grow: 1;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 10px 15px;
        resize: none;
        max-height: 120px;
        outline: none;
        transition: border 0.2s;
        font-family: inherit;
    }

    .chat-input:focus {
        border-color: #4f46e5;
    }

    .send-btn {
        background: #4f46e5;
        color: white;
        border: none;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        margin-left: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
        flex-shrink: 0;
    }

    .send-btn:hover {
        background: #4338ca;
    }

    .send-btn:disabled {
        background: #9ca3af;
        cursor: not-allowed;
    }

    .chatbot-footer {
        padding: 8px 15px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        text-align: center;
        color: #6b7280;
        font-size: 0.7rem;
    }

    .typing-indicator {
        display: flex;
        padding: 10px 15px;
        background: white;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        width: fit-content;
        margin-bottom: 15px;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background: #9ca3af;
        border-radius: 50%;
        margin: 0 2px;
        animation: typingAnimation 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: 0s; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typingAnimation {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-5px); }
    }
    </style>
</head>
<body>

<div id="chatbot-container" class="chatbot-container">
    <div class="chatbot-header">
        <div class="chatbot-avatar">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4f46e5">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-3.5-8.5h7c.28 0 .5-.22.5-.5s-.22-.5-.5-.5h-7c-.28 0-.5.22-.5.5s.22.5.5.5zm0 2h5c.28 0 .5-.22.5-.5s-.22-.5-.5-.5h-5c-.28 0-.5.22-.5.5s.22.5.5.5z"/>
            </svg>
        </div>
        <h3 class="chatbot-title">Charity Assistant</h3>
        <button class="chatbot-close-btn" onclick="toggleChatbot()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
            </svg>
        </button>
    </div>

    <div id="chat-messages" class="chat-messages">
        <div class="chat-message bot-message">
            <div class="message-content">
                Hello! I'm your Charity Assistant. How can I help you today?
            </div>
            <div class="message-time">Just now</div>
        </div>
    </div>

    <div class="chat-input-container">
        <textarea
            id="chat-message"
            class="chat-input"
            placeholder="Type your message..."
            rows="1"
            oninput="autoResize(this)"
            onkeypress="if(event.keyCode === 13 && !event.shiftKey) {event.preventDefault(); sendMessage();}"
        ></textarea>
        <button id="send-btn" class="send-btn" onclick="sendMessage()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
            </svg>
        </button>
    </div>

    <div class="chatbot-footer">
        <small>Powered by Charity Platform</small>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbot = document.getElementById('chatbot-container');
    setTimeout(() => {
        chatbot.classList.add('active');
    }, 300);
});

function toggleChatbot() {
    const chatbot = document.getElementById('chatbot-container');
    chatbot.classList.toggle('active');
}

function autoResize(textarea) {
    textarea.style.height = 'auto';
    textarea.style.height = (textarea.scrollHeight) + 'px';
}

function addMessage(text, sender) {
    const chatMessages = document.getElementById('chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('chat-message', sender + '-message');

    const contentDiv = document.createElement('div');
    contentDiv.classList.add('message-content');
    contentDiv.innerText = text;

    const timeDiv = document.createElement('div');
    timeDiv.classList.add('message-time');
    timeDiv.innerText = new Date().toLocaleTimeString();

    messageDiv.appendChild(contentDiv);
    messageDiv.appendChild(timeDiv);
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTyping() {
    const chatMessages = document.getElementById('chat-messages');
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing';
    typingDiv.classList.add('typing-indicator');
    typingDiv.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTyping() {
    const typingDiv = document.getElementById('typing');
    if (typingDiv) typingDiv.remove();
}

function sendMessage() {
    const input = document.getElementById('chat-message');
    const message = input.value.trim();

    if (!message) return;

    addMessage(message, 'user');
    input.value = '';
    autoResize(input);
    showTyping();

    fetch('/chatbot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => response.json())
    .then(data => {
        removeTyping();
        addMessage(data.reply, 'bot');
    })
    .catch(error => {
        removeTyping();
        addMessage("Oops! Something went wrong.", 'bot');
    });
}
</script>

</body>
</html>
