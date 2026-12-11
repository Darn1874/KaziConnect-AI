
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('kazi-chat-toggle');
    const windowBox = document.getElementById('kazi-chat-window');
    const close = document.getElementById('kazi-chat-close');
    const form = document.getElementById('kazi-chat-form');
    const input = document.getElementById('kazi-chat-input');
    const messages = document.getElementById('kazi-chat-messages');
    const sendButton = document.getElementById('kazi-chat-send');

    if (!toggle || !windowBox || !form) return;

    // Change this if your PHP endpoint has a different location.
    const endpoint = windowBox.dataset.endpoint;

    let history = [];
    let busy = false;

    function openChat() {
        windowBox.classList.add('open');
        windowBox.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        input.focus();
    }

    function closeChat() {
        windowBox.classList.remove('open');
        windowBox.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        if (windowBox.classList.contains('open')) {
            closeChat();
        } else {
            openChat();
        }
    });

    close.addEventListener('click', closeChat);

    function addMessage(role, text) {
        const row = document.createElement('div');
        row.className = 'kazi-message ' + role;

        const avatar = document.createElement('div');
        avatar.className = 'kazi-message-avatar';
        avatar.textContent = role === 'user' ? 'You' : 'K';

        const content = document.createElement('div');
        content.className = 'kazi-message-content';
        content.textContent = text;

        row.appendChild(avatar);
        row.appendChild(content);

        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;

        return row;
    }

    function setBusy(value) {
        busy = value;
        sendButton.disabled = value;
        input.disabled = value;
        sendButton.textContent = value ? '…' : '➤';
    }

    async function sendMessage(text) {
        text = text.trim();

        if (!text || busy) return;

        addMessage('user', text);

        const previousHistory = history.slice();

        history.push({
            role: 'user',
            content: text
        });

        input.value = '';
        setBusy(true);

        const typing = addMessage('assistant', 'KaziConnect AI is typing...');

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: text,
                    history: previousHistory
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'Unable to get a response.');
            }

            typing.querySelector('.kazi-message-content').textContent = data.reply;

            history.push({
                role: 'assistant',
                content: data.reply
            });

            // Keep conversation history manageable.
            history = history.slice(-10);

        } catch (error) {
            typing.querySelector('.kazi-message-content').textContent =
                error.message || 'Sorry, something went wrong. Please try again.';
        } finally {
            setBusy(false);
            input.focus();
            messages.scrollTop = messages.scrollHeight;
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        sendMessage(input.value);
    });

    document.querySelectorAll('.kazi-chat-suggestions button').forEach(function (button) {
        button.addEventListener('click', function () {
            sendMessage(button.dataset.question || button.textContent);
        });
    });

});
