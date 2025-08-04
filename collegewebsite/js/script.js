document.addEventListener('DOMContentLoaded', function() {
    // --- Responsive Navigation Toggle ---
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        // Close nav when a link is clicked (useful for mobile)
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (navLinks.classList.contains('active')) {
                    navLinks.classList.remove('active');
                }
            });
        });
    }

    // --- Basic Chat Board Toggle (Frontend only - no real chat functionality) ---
    const openChatBtn = document.getElementById('openChat');
    const closeChatBtn = document.getElementById('closeChat');
    const chatBoard = document.getElementById('chatBoard');
    const chatInput = document.getElementById('chatInput');
    const sendMessageBtn = document.getElementById('sendMessage');
    const chatMessages = document.getElementById('chatMessages');

    if (openChatBtn && closeChatBtn && chatBoard && chatInput && sendMessageBtn && chatMessages) {
        openChatBtn.addEventListener('click', () => {
            chatBoard.classList.add('active');
        });

        closeChatBtn.addEventListener('click', () => {
            chatBoard.classList.remove('active');
        });

        sendMessageBtn.addEventListener('click', () => {
            const message = chatInput.value.trim();
            if (message) {
                const messageElement = document.createElement('p');
                messageElement.textContent = `You: ${message}`;
                chatMessages.appendChild(messageElement);
                chatInput.value = '';
                chatMessages.scrollTop = chatMessages.scrollHeight; // Scroll to bottom

                // Simulate a simple bot response after a short delay
                setTimeout(() => {
                    const botMessage = document.createElement('p');
                    botMessage.textContent = `PBR VITS: Thank you for your message. We'll get back to you soon.`; // Bot name changed
                    chatMessages.appendChild(botMessage);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 1000);
            }
        });

        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessageBtn.click();
            }
        });
    }

    // --- Active navigation link highlighting (simple for dynamic pages) ---
    const currentPath = window.location.pathname;
    const navLinksArray = Array.from(document.querySelectorAll('nav ul li a'));

    navLinksArray.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref) {
            // Remove ../ and .php/.html for comparison
            const cleanedLinkHref = linkHref.replace(/\.\.\//g, '').replace(/\.php|\.html/g, '');
            const cleanedCurrentPath = currentPath.split('/').pop().replace(/\.php|\.html/g, '');

            if (cleanedLinkHref === cleanedCurrentPath) {
                // Ensure 'Home' is active on root if path is empty (e.g., collegewebsite/)
                if (cleanedLinkHref === 'index' && cleanedCurrentPath === '') {
                    link.classList.add('active');
                } else if (cleanedLinkHref !== 'index' || cleanedCurrentPath !== '') { // Avoid making both index and another page active
                    link.classList.add('active');
                }
            } else {
                link.classList.remove('active');
            }
        }
    });
});