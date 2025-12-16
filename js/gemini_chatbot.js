document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const chatToggle = document.querySelector('.chat-toggle');
    const chatContainer = document.querySelector('.chat-container');
    const closeBtn = document.querySelector('.close-btn');
    const chatBody = document.querySelector('.chat-body');
    const chatInput = document.querySelector('.chat-input input');
    const sendBtn = document.querySelector('.chat-input button');

    // Toggle chat visibility
    chatToggle.addEventListener('click', function() {
        chatContainer.classList.toggle('hidden');
        chatToggle.classList.toggle('hidden');
        
        // Add welcome message if it's the first time opening
        if (chatBody.children.length === 0) {
            addBotMessage("Hello! I'm your cooking assistant powered by Gemini AI. Ask me anything about recipes, cooking techniques, or ingredients!");
        }
    });

    // Close chat
    closeBtn.addEventListener('click', function() {
        chatContainer.classList.add('hidden');
        chatToggle.classList.remove('hidden');
    });

    // Send message on button click
    sendBtn.addEventListener('click', sendMessage);

    // Send message on Enter key
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Function to send message
    function sendMessage() {
        const message = chatInput.value.trim();
        if (message === '') return;

        // Add user message to chat
        addUserMessage(message);
        
        // Clear input
        chatInput.value = '';
        
        // Show typing indicator
        showTypingIndicator();
        
        // Send message to Gemini API
        fetch('gemini_api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            // Hide typing indicator
            hideTypingIndicator();
            
            // Add bot response to chat
            addBotMessage(data.response);
        })
        .catch(error => {
            // Hide typing indicator
            hideTypingIndicator();
            
            // Add error message
            addBotMessage("Sorry, I'm having trouble connecting to the Gemini AI service. Please try again later.");
            console.error('Error:', error);
        });
    }

    // Function to add user message to chat
    function addUserMessage(message) {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message', 'user-message');
        messageElement.textContent = message;
        chatBody.appendChild(messageElement);
        scrollToBottom();
    }

    // Function to add bot message to chat
    function addBotMessage(message) {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message', 'bot-message');
        messageElement.textContent = message;
        chatBody.appendChild(messageElement);
        scrollToBottom();
    }

    // Function to show typing indicator
    function showTypingIndicator() {
        const typingIndicator = document.createElement('div');
        typingIndicator.classList.add('typing-indicator');
        typingIndicator.innerHTML = '<span></span><span></span><span></span>';
        typingIndicator.id = 'typing-indicator';
        chatBody.appendChild(typingIndicator);
        scrollToBottom();
    }

    // Function to hide typing indicator
    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Function to scroll chat to bottom
    function scrollToBottom() {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
});