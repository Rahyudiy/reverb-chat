<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Live Bubble Chat</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>


    <div id="bubble-area"></div>

    <div class="chat-form">

        <input type="text" id="username" class="input username-input" placeholder="Username"
            value="User{{ rand(1, 99) }}">

        <input type="text" id="message" class="input" placeholder="Type message...">

        <button id="send" class="send-btn">
            Send
        </button>

    </div>

    <script type="module">
        const messageInput = document.getElementById('message');
        const username = document.getElementById('username');
        const bubbleArea = document.getElementById('bubble-area');

        // CREATE MESSAGE
        function addMessage(user, text) {

            const div = document.createElement('div');

            div.className = 'message';


            const x = Math.random() * (window.innerWidth - 320);
            const y = Math.random() * (window.innerHeight - 220);

            div.style.left = `${x}px`;
            div.style.top = `${y}px`;

            div.innerHTML = `
                <strong>${user}</strong>
                <span>${text}</span>
            `;

            bubbleArea.appendChild(div);

            setTimeout(() => {
                div.remove();
            }, 20000);
        }

        window.Echo
            .channel('chat')
            .listen('MessageSent', (e) => {

                console.log('Realtime Event:', e);

                addMessage(e.username, e.message);
            });

        //kirim msg
        document.getElementById('send').addEventListener('click', async () => {

            const text = messageInput.value.trim();

            if (!text) return;

            await fetch('/send', {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },

                body: JSON.stringify({
                    username: username.value,
                    message: text,
                })
            });

            messageInput.value = '';
        });

        //enter
        messageInput.addEventListener('keydown', (e) => {

            if (e.key === 'Enter') {
                document.getElementById('send').click();
            }
        });
    </script>

</body>

</html>
