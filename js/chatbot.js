document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const chatToggle = document.querySelector('.chat-toggle');
    const chatContainer = document.querySelector('.chat-container');
    const closeBtn = document.querySelector('.close-btn');
    const chatBody = document.querySelector('.chat-body');
    const chatInput = document.querySelector('.chat-input input');
    const sendBtn = document.querySelector('.chat-input button');
    
    // Chatbase API URL
    const chatbaseUrl = 'https://www.chatbase.co/api/v1/chat';
    const chatbotId = '4eiOXXeA2afy46khdx7RS';
    const secretKey = '2vkq0ybn20dh73mrn818spu3a3mnzqmm';
    
    // Initialize Chatbase
    (function(){
        if(!window.chatbase||window.chatbase("getState")!=="initialized"){
            window.chatbase=(...arguments)=>{
                if(!window.chatbase.q){window.chatbase.q=[]}
                window.chatbase.q.push(arguments)
            };
            window.chatbase=new Proxy(window.chatbase,{
                get(target,prop){
                    if(prop==="q"){return target.q}
                    return(...args)=>target(prop,...args)
                }
            })
        }
        
        const onLoad=function(){
            const script=document.createElement("script");
            script.src="https://www.chatbase.co/embed.min.js";
            script.id="4eiOXXeA2afy46khdx7RS";
            script.domain="www.chatbase.co";
            document.body.appendChild(script);
            
            // Configure Chatbase after script loads
            script.onload = function() {
                if (window.chatbase) {
                    window.chatbase('config', {
                        chatbotId: '4eiOXXeA2afy46khdx7RS',
                        domain: 'www.chatbase.co'
                    });
                }
            };
        };
        
        if(document.readyState==="complete"){
            onLoad();
        } else {
            window.addEventListener("load", onLoad);
        }
    })();

    // Toggle chat visibility
    chatToggle.addEventListener('click', function() {
        chatContainer.classList.toggle('hidden');
        chatToggle.classList.toggle('hidden');
        
        // Add welcome message if it's the first time opening
        if (chatBody.children.length === 0) {
            addBotMessage("Hello! I'm your cooking assistant. Ask me anything about recipes, cooking techniques, or ingredients!");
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

    // Function to generate hash for user verification
    function generateUserHash(userId) {
        // This is a simplified version - server-side implementation is more secure
        // In production, this should be done server-side
        return Array.from(
            new Uint8Array(
                new TextEncoder().encode(userId + secretKey)
            )
        ).map(b => b.toString(16).padStart(2, '0')).join('');
    }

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
        
        // Get user ID (in a real app, this would be from your authentication system)
        const userId = 'user_' + Math.random().toString(36).substring(2, 15);
        
        // Send message to Chatbase API
        fetch(chatbaseUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'x-chatbase-bot-id': chatbotId,
                'x-chatbase-user-id': userId,
                'x-chatbase-signature': generateUserHash(userId)
            },
            body: JSON.stringify({
                messages: [
                    {
                        content: message,
                        role: 'user'
                    }
                ]
            })
        })
        .then(response => response.json())
        .then(data => {
            // Hide typing indicator
            hideTypingIndicator();
            
            // Add bot response to chat
            if (data && data.response && data.response.content) {
                addBotMessage(data.response.content);
            } else {
                addBotMessage("I'm sorry, I couldn't process your request at this time.");
            }
        })
        .catch(error => {
            // Hide typing indicator
            hideTypingIndicator();
            
            // Add error message
            addBotMessage("Sorry, I'm having trouble connecting to the chef assistant. Please try again later.");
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