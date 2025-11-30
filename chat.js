document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.querySelector('.chat-messages');
    const form = document.querySelector('form');
    const contentInput = document.getElementById('content');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function getMessages() {
        fetch('get_messages.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) return;
                
                chatMessages.innerHTML = '';
                data.forEach(msg => {
                    const div = document.createElement('div');
                    div.className = 'message';
                    div.innerHTML = `
                        <span class='nickname'>${escapeHtml(msg.username)}:</span>
                        <span class='content'>${escapeHtml(msg.content)}</span>
                        <br>
                        <span class='time'>${msg.timestamp}</span>
                    `;
                    chatMessages.appendChild(div);
                });
                // Scroll to bottom
                chatMessages.scrollTop = chatMessages.scrollHeight;
            })
            .catch(error => console.error('Error fetching messages:', error));
    }

    // Initial load
    getMessages();

    // Send message
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const content = contentInput.value.trim();
        if (!content) return;

        const formData = new FormData();
        formData.append('content', content);

        fetch('send_message.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                contentInput.value = '';
                getMessages();
            }
        })
        .catch(error => console.error('Error sending message:', error));
    });

    // Poll every 3 seconds
    setInterval(getMessages, 3000);
});
