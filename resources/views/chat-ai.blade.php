
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BAWANGCERDAS AI - Asisten Pertanian</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7f2;
            color: #26352a;
            min-height: 100vh;
        }

        .container {
            max-width: 1050px;
            margin: auto;
            padding: 30px 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 35px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: #397c43;
            color: white;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .brand h2 {
            font-size: 19px;
            font-weight: 800;
        }

        .brand p {
            color: #849087;
            font-size: 12px;
            margin-top: 4px;
        }

        .back {
            text-decoration: none;
            color: #397c43;
            font-weight: 600;
            font-size: 13px;
        }

        .hero {
            text-align: center;
            margin: 45px 0 30px;
        }

        .hero-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 30px;
            font-weight: 800;
            color: #285d32;
        }

        .hero p {
            color: #7c897e;
            font-size: 14px;
            margin-top: 12px;
            line-height: 1.7;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 18px;
            padding: 8px 14px;
            background: #e5f3e6;
            color: #397c43;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #39a84b;
            border-radius: 50%;
        }

        .chat-box {
            background: white;
            border: 1px solid #e6ebe4;
            border-radius: 20px;
            min-height: 400px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(0,0,0,.035);
        }

        .welcome {
            text-align: center;
            padding: 45px 15px;
        }

        .welcome h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #879187;
            font-size: 13px;
            line-height: 1.7;
        }

        .suggestions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .suggestion {
            background: #f8faf6;
            border: 1px solid #e5ebdf;
            padding: 15px;
            border-radius: 12px;
            cursor: pointer;
            text-align: left;
            color: #405443;
            font-size: 12px;
            line-height: 1.6;
            transition: .2s;
        }

        .suggestion:hover {
            background: #edf5e9;
            border-color: #80aa7b;
        }

        .message {
            display: flex;
            margin-bottom: 22px;
            gap: 12px;
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .avatar {
            width: 35px;
            height: 35px;
            min-width: 35px;
            border-radius: 11px;
            background: #e7f2e5;
            display: grid;
            place-items: center;
        }

        .user .avatar {
            background: #397c43;
            color: white;
        }

        .bubble {
            max-width: 80%;
            background: #f5f8f3;
            padding: 14px 17px;
            border-radius: 4px 15px 15px 15px;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .user .bubble {
            background: #397c43;
            color: white;
            border-radius: 15px 4px 15px 15px;
        }

        .input-area {
            margin-top: 20px;
            background: white;
            border: 1px solid #e3e9e0;
            padding: 10px;
            border-radius: 16px;
            display: flex;
            gap: 10px;
        }

        .input-area textarea {
            flex: 1;
            border: none;
            outline: none;
            resize: none;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            min-height: 45px;
            max-height: 120px;
        }

        .send-btn {
            border: none;
            background: #397c43;
            color: white;
            padding: 0 22px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .send-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .note {
            text-align: center;
            color: #a0aaa0;
            font-size: 11px;
            margin-top: 15px;
        }

        @media(max-width:600px) {
            .hero h1 {
                font-size: 24px;
            }

            .suggestions {
                grid-template-columns: 1fr;
            }

            .chat-box {
                padding: 15px;
            }

            .bubble {
                max-width: 90%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div class="brand">
            <div class="logo">🧅</div>
            <div>
                <h2>BAWANGCERDAS AI</h2>
                <p>Smart Agriculture Assistant</p>
            </div>
        </div>

        <a href="{{ url('/') }}" class="back">← Kembali</a>
    </header>

    <section class="hero">
        <div class="hero-icon">🌱</div>
        <h1>Asisten Pertanian Cerdas</h1>
        <p>
            Temukan informasi dan solusi pertanian bawang merah
            melalui bantuan kecerdasan buatan.
        </p>

        <div class="status">
            <span class="status-dot"></span>
            AI Assistant
        </div>
    </section>

    <main>
        <div class="chat-box" id="chatBox">

            <div class="welcome" id="welcome">
                <h3>Halo, Petani! 👋</h3>
                <p>
                    Ada yang ingin kamu tanyakan seputar budidaya
                    bawang merah hari ini?
                </p>

                <div class="suggestions">
                    <button class="suggestion" onclick="useSuggestion(this)">
                        🌱 Bagaimana cara menanam bawang merah yang baik?
                    </button>

                    <button class="suggestion" onclick="useSuggestion(this)">
                        💧 Bagaimana mengatur penyiraman bawang merah?
                    </button>

                    <button class="suggestion" onclick="useSuggestion(this)">
                        🐛 Bagaimana mengatasi hama pada bawang merah?
                    </button>

                    <button class="suggestion" onclick="useSuggestion(this)">
                        🌾 Bagaimana cara meningkatkan hasil panen?
                    </button>
                </div>
            </div>

        </div>

        <div class="input-area">
            <textarea
                id="messageInput"
                placeholder="Tulis pertanyaan pertanianmu di sini..."
                rows="1"
            ></textarea>

            <button class="send-btn" id="sendBtn" onclick="sendMessage()">
                Kirim ↑
            </button>
        </div>

        <p class="note">
            Jawaban AI dapat mengandung kesalahan. Periksa informasi penting
            dengan sumber pertanian terpercaya.
        </p>
    </main>

</div>

<script>
    const input = document.getElementById('messageInput');
    const chatBox = document.getElementById('chatBox');
    const sendBtn = document.getElementById('sendBtn');

    function useSuggestion(button) {
        input.value = button.innerText.replace(/^🌱 |^💧 |^🐛 |^🌾 /, '');
        input.focus();
    }

    function addMessage(text, type) {
        const message = document.createElement('div');
        message.className = 'message ' + type;

        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        avatar.textContent = type === 'user' ? '👨‍🌾' : '🧅';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        message.appendChild(avatar);
        message.appendChild(bubble);

        chatBox.appendChild(message);
        chatBox.scrollTop = chatBox.scrollHeight;

        return bubble;
    }

    async function sendMessage() {
        const message = input.value.trim();

        if (!message || sendBtn.disabled) return;

        document.getElementById('welcome')?.remove();

        addMessage(message, 'user');

        input.value = '';
        sendBtn.disabled = true;
        sendBtn.textContent = '...';

        const loading = addMessage('BAWANGCERDAS AI sedang berpikir...', 'bot');

        try {
            const response = await fetch(
                "{{ route('chat-ai.send') }}",
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        message: message
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal mendapatkan jawaban AI.');
            }

            loading.textContent = data.answer || 'AI tidak memberikan jawaban.';

        } catch (error) {
            loading.textContent = 'Maaf, terjadi kesalahan: ' + error.message;

        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Kirim ↑';
            input.focus();
        }
    }

    input.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    });
</script>

</body>
</html>
