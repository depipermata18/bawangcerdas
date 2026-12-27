
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BAWANGCERDAS AI | Smart Farming Nganjuk</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bawangcerdas.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #173F32;
            --green: #397653;
            --green-soft: #EAF2E9;
            --lime: #C8DD91;
            --cream: #F7F6EF;
            --white: #FFFFFF;
            --text: #293B31;
            --muted: #849087;
            --border: #E8EDE7;
            --shadow: 0 5px 22px rgba(23, 63, 50, .045);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            text-decoration: none;
        }

        .page {
            max-width: 1240px;
            width: 100%;
            margin: auto;
            padding: 24px 32px;
        }

        /* HEADER */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #E1E8E0;
            border-radius: 10px;
            background: white;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .back-button:hover {
            background: var(--green-soft);
            border-color: #B8CEB8;
            transform: translateX(-2px);
        }

        .back-arrow {
            font-size: 18px;
            line-height: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--dark);
            color: white;
            font-size: 20px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -.3px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .status {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            background: #EDF4EC;
            border: 1px solid #DFEBDD;
            color: var(--green);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #64A66B;
            border-radius: 50%;
        }

        /* HERO */

        .hero {
            min-height: 145px;
            padding: 25px 30px;
            margin-bottom: 21px;
            border-radius: 17px;
            background: linear-gradient(115deg, #173F32, #397653);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            overflow: hidden;
            position: relative;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: var(--lime);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .hero h1 {
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(22px, 2.5vw, 29px);
            font-weight: 800;
            letter-spacing: -.6px;
            line-height: 1.3;
            margin: 0 0 7px;
        }

        .hero p {
            color: rgba(255,255,255,.82);
            font-size: 12px;
            line-height: 1.6;
            max-width: 510px;
            margin: 0;
        }

        .hero-decoration {
            font-size: 58px;
            opacity: .2;
            padding-right: 15px;
            flex-shrink: 0;
        }

        /* MAIN LAYOUT */

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 260px;
            gap: 19px;
            align-items: start;
        }

        .chat-card,
        .side-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .chat-card {
            min-width: 0;
            min-height: 570px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid var(--border);
        }

        .chat-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: var(--dark);
        }

        .chat-subtitle {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .reset-button {
            border: 1px solid var(--border);
            background: white;
            color: #718076;
            border-radius: 8px;
            padding: 8px 11px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .reset-button:hover {
            background: var(--green-soft);
            color: var(--dark);
        }

        /* CHAT AREA */

        .chat-box {
            flex: 1;
            min-height: 390px;
            max-height: 550px;
            overflow-y: auto;
            padding: 23px;
            background: #FEFFFD;
            scroll-behavior: smooth;
        }

        .welcome {
            max-width: 430px;
            margin: 38px auto 28px;
            text-align: center;
        }

        .welcome-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: var(--green-soft);
            font-size: 27px;
        }

        .welcome h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            color: var(--dark);
            margin: 0 0 8px;
        }

        .welcome p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .message-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 19px;
        }

        .message-row.user {
            justify-content: flex-end;
        }

        .avatar {
            width: 31px;
            height: 31px;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--green-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .user .avatar {
            order: 2;
            background: var(--dark);
            color: white;
        }

        .message-content {
            max-width: 80%;
            min-width: 0;
        }

        .message-name {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .user .message-name {
            text-align: right;
        }

        .bubble {
            background: #F1F5EF;
            color: #35483C;
            padding: 12px 15px;
            border-radius: 4px 13px 13px 13px;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .user .bubble {
            background: var(--dark);
            color: white;
            border-radius: 13px 4px 13px 13px;
        }

        /* LOADING */

        .typing {
            display: flex;
            align-items: center;
            gap: 5px;
            width: fit-content;
            padding: 13px 15px;
            background: #F1F5EF;
            border-radius: 4px 13px 13px 13px;
        }

        .typing span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #6C9278;
            animation: bounce .8s infinite alternate;
        }

        .typing span:nth-child(2) {
            animation-delay: .2s;
        }

        .typing span:nth-child(3) {
            animation-delay: .4s;
        }

        @keyframes bounce {
            from { transform: translateY(0); opacity: .5; }
            to { transform: translateY(-5px); opacity: 1; }
        }

        /* INPUT */

        .input-area {
            padding: 15px 19px 12px;
            background: white;
            border-top: 1px solid var(--border);
        }

        .input-wrap {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            padding: 8px 9px 8px 14px;
            background: #FBFCFA;
            border: 1px solid #DDE6DD;
            border-radius: 12px;
            transition: .2s;
        }

        .input-wrap:focus-within {
            border-color: #83A88B;
            box-shadow: 0 0 0 3px rgba(57,118,83,.07);
        }

        .input-wrap textarea {
            flex: 1;
            min-width: 0;
            min-height: 26px;
            max-height: 100px;
            padding: 5px 0;
            resize: none;
            outline: none;
            border: none;
            background: transparent;
            color: var(--text);
            font-size: 12px;
            line-height: 1.6;
        }

        .input-wrap textarea::placeholder {
            color: #A0AAA2;
        }

        .send-button {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border: none;
            border-radius: 10px;
            background: var(--dark);
            color: white;
            font-size: 17px;
            transition: .2s;
        }

        .send-button:hover {
            background: var(--green);
            transform: translateY(-1px);
        }

        .send-button:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        .input-hint {
            text-align: center;
            color: #A0AAA2;
            font-size: 10px;
            margin-top: 9px;
        }

        /* SIDEBAR */

        .side-card {
            padding: 18px;
            margin-bottom: 15px;
        }

        .side-title {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 800;
            margin: 0 0 7px;
        }

        .side-description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin: 0 0 14px;
        }

        .suggestion {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px;
            margin-bottom: 8px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #FBFCFA;
            color: #46564B;
            text-align: left;
            font-size: 11px;
            line-height: 1.5;
            transition: .2s;
        }

        .suggestion:hover {
            background: var(--green-soft);
            border-color: #B9CFBA;
        }

        .suggestion-icon {
            font-size: 16px;
            flex-shrink: 0;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 15px;
        }

        .info-icon {
            font-size: 16px;
        }

        .info-text {
            color: #718076;
            font-size: 11px;
            line-height: 1.6;
        }

        .info-text strong {
            display: block;
            color: var(--dark);
            margin-bottom: 2px;
        }

        .error-message {
            padding: 11px 13px;
            margin-bottom: 15px;
            border: 1px solid #F0D7D3;
            border-radius: 9px;
            background: #FFF3F1;
            color: #A33D35;
            font-size: 11px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #9AA49C;
            font-size: 10px;
            line-height: 1.6;
        }

        /* TABLET */

        @media (max-width: 900px) {
            .page {
                padding: 20px;
            }

            .layout {
                grid-template-columns: minmax(0, 1fr) 225px;
                gap: 14px;
            }

            .chat-box {
                padding: 18px;
            }
        }

        /* MOBILE */

        @media (max-width: 680px) {
            .page {
                padding: 13px;
            }

            .topbar {
                margin-bottom: 16px;
                gap: 7px;
            }

            .header-left {
                gap: 9px;
            }

            .back-button {
                padding: 8px 9px;
                gap: 4px;
                font-size: 10px;
            }

            .back-arrow {
                font-size: 16px;
            }

            .brand {
                gap: 7px;
            }

            .brand-icon {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                font-size: 17px;
            }

            .brand-name {
                font-size: 11px;
            }

            .brand-subtitle {
                font-size: 8px;
            }

            .status {
                padding: 7px 8px;
                font-size: 9px;
                gap: 5px;
            }

            .hero {
                min-height: 119px;
                padding: 18px;
                margin-bottom: 15px;
                border-radius: 14px;
            }

            .hero-label {
                font-size: 9px;
                margin-bottom: 7px;
            }

            .hero h1 {
                font-size: 19px;
            }

            .hero p {
                max-width: 280px;
                font-size: 10px;
            }

            .hero-decoration {
                font-size: 39px;
                padding: 0;
            }

            .layout {
                display: flex;
                flex-direction: column;
                gap: 13px;
            }

            .chat-card {
                width: 100%;
                min-height: 520px;
            }

            .chat-header {
                padding: 13px;
            }

            .chat-box {
                min-height: 340px;
                max-height: 420px;
                padding: 15px 12px;
            }

            .welcome {
                margin: 27px auto;
            }

            .welcome h2 {
                font-size: 16px;
            }

            .welcome p {
                font-size: 11px;
            }

            .message-content {
                max-width: 86%;
            }

            .bubble {
                padding: 11px 12px;
                font-size: 12px;
            }

            .input-area {
                padding: 12px;
            }

            .side-panel {
                width: 100%;
            }

            .side-card {
                padding: 15px;
                margin-bottom: 12px;
            }

            .suggestion {
                padding: 10px;
            }

            .footer {
                margin-top: 15px;
            }
        }

        @media (max-width: 380px) {
            .page {
                padding: 10px;
            }

            .header-left {
                gap: 6px;
            }

            .back-button {
                padding: 7px;
            }

            .brand-name {
                font-size: 10px;
            }

            .brand-subtitle {
                font-size: 8px;
            }

            .status {
                padding: 6px;
                font-size: 8px;
            }

            .hero {
                padding: 15px;
            }

            .hero h1 {
                font-size: 17px;
            }

            .hero-decoration {
                font-size: 31px;
            }
        }
    
        .logo-img { width: 72%; height: 72%; object-fit: contain; }
        .brand-icon:has(.logo-img), .welcome-icon:has(.logo-img), .avatar:has(.logo-img) { background: #fff; }
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <header class="topbar">

        <div class="header-left">

            <!-- GANTI URL INI JIKA ROUTE DASHBOARD BERBEDA -->
            <a href="{{ route('dashboard') }}" class="back-button">
                <span class="back-arrow">←</span>
                <span>Kembali</span>
            </a>

            <div class="brand">
                <div class="brand-icon"><img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="Logo BawangCerdas AI" class="logo-img"></div>
                <div>
                    <div class="brand-name">BAWANGCERDAS AI</div>
                    <div class="brand-subtitle">Smart Farming Nganjuk</div>
                </div>
            </div>

        </div>

        <div class="status">
            <span class="status-dot"></span>
            Asisten AI
        </div>

    </header>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">
            <div class="hero-label">SMART AGRICULTURE ASSISTANT</div>

            <h1>Teman Cerdas Petani Bawang</h1>

            <p>
                Dapatkan informasi dan panduan budidaya bawang merah
                melalui asisten AI BAWANGCERDAS.
            </p>
        </div>

        <div class="hero-decoration">🌾</div>

    </section>

    <!-- MAIN -->
    <main class="layout">

        <!-- CHAT -->
        <section class="chat-card">

            <div class="chat-header">

                <div>
                    <div class="chat-title">Percakapan AI</div>
                    <div class="chat-subtitle">
                        Tanyakan kebutuhan pertanian Anda
                    </div>
                </div>

                <button class="reset-button" id="clearBtn" type="button">
                    ↻ Reset
                </button>

            </div>

            <div class="chat-box" id="chatBox">

                <div class="welcome" id="welcome">

                    <div class="welcome-icon"><img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="Logo BawangCerdas AI" class="logo-img"></div>

                    <h2>Halo, Selamat Datang!</h2>

                    <p>
                        Saya BAWANGCERDAS AI. Saya siap membantu Anda
                        memahami budidaya bawang merah, perawatan tanaman,
                        hama, penyakit, dan informasi pertanian.
                    </p>

                </div>

            </div>

            <!-- INPUT -->
            <div class="input-area">

                <div class="input-wrap">

                    <textarea
                        id="messageInput"
                        rows="1"
                        placeholder="Tulis pertanyaan pertanian Anda..."
                        aria-label="Tulis pesan"
                    ></textarea>

                    <button
                        class="send-button"
                        id="sendBtn"
                        type="button"
                        aria-label="Kirim pesan"
                    >➤</button>

                </div>

                <div class="input-hint">
                    Enter untuk mengirim · Shift + Enter untuk baris baru
                </div>

            </div>

        </section>

        <!-- SIDEBAR -->
        <aside class="side-panel">

            <div class="side-card">

                <h3 class="side-title">Pertanyaan Cepat</h3>

                <p class="side-description">
                    Pilih topik berikut untuk memulai percakapan.
                </p>

                <button class="suggestion" type="button"
                    data-question="Bagaimana cara menanam bawang merah yang baik dan benar?">
                    <span class="suggestion-icon">🌱</span>
                    <span>Tips budidaya bawang merah</span>
                </button>

                <button class="suggestion" type="button"
                    data-question="Apa saja penyakit yang sering menyerang tanaman bawang merah dan bagaimana cara mengatasinya?">
                    <span class="suggestion-icon">🍃</span>
                    <span>Hama dan penyakit tanaman</span>
                </button>

                <button class="suggestion" type="button"
                    data-question="Bagaimana cara menentukan waktu penyiraman bawang merah yang tepat?">
                    <span class="suggestion-icon">💧</span>
                    <span>Pengelolaan penyiraman</span>
                </button>

                <button class="suggestion" type="button"
                    data-question="Apa yang perlu diperhatikan saat bawang merah memasuki fase pembentukan umbi?">
                    <span class="suggestion-icon">🧅</span>
                    <span>Fase pertumbuhan umbi</span>
                </button>

                <button class="suggestion" type="button"
                    data-question="Bagaimana cara mengetahui bawang merah siap dipanen?">
                    <span class="suggestion-icon">🌾</span>
                    <span>Waktu panen bawang merah</span>
                </button>

            </div>

            <div class="side-card">

                <h3 class="side-title">Tentang Asisten AI</h3>

                <div class="info-item">
                    <span class="info-icon">🧠</span>
                    <div class="info-text">
                        <strong>Informasi Pertanian</strong>
                        Membantu memahami budidaya bawang merah.
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">💬</span>
                    <div class="info-text">
                        <strong>Tanya Jawab Interaktif</strong>
                        Gunakan bahasa sehari-hari untuk bertanya.
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">📌</span>
                    <div class="info-text">
                        <strong>Informasi Pendukung</strong>
                        Sesuaikan panduan AI dengan kondisi lahan sebenarnya.
                    </div>
                </div>

            </div>

        </aside>

    </main>

    <footer class="footer">
        © {{ date('Y') }} BAWANGCERDAS AI · Smart Farming Nganjuk
    </footer>

</div>

<script>
    const input = document.getElementById('messageInput');
    const chatBox = document.getElementById('chatBox');
    const sendBtn = document.getElementById('sendBtn');
    const clearBtn = document.getElementById('clearBtn');

    let isSending = false;

    function scrollToBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function addMessage(text, type) {
        const welcome = document.getElementById('welcome');

        if (welcome) {
            welcome.remove();
        }

        const row = document.createElement('div');
        row.className = `message-row ${type}`;

        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        if (type === 'user') {
            avatar.textContent = '👤';
        } else {
            avatar.innerHTML = '<img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="Logo BawangCerdas AI" class="logo-img">';
        }

        const content = document.createElement('div');
        content.className = 'message-content';

        const name = document.createElement('div');
        name.className = 'message-name';
        name.textContent = type === 'user' ? 'Anda' : 'BAWANGCERDAS AI';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        content.appendChild(name);
        content.appendChild(bubble);

        row.appendChild(avatar);
        row.appendChild(content);

        chatBox.appendChild(row);
        scrollToBottom();

        return { row, bubble };
    }

    function addLoading() {
        const row = document.createElement('div');
        row.className = 'message-row';

        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        avatar.innerHTML = '<img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="Logo BawangCerdas AI" class="logo-img">';

        const content = document.createElement('div');
        content.className = 'message-content';

        const name = document.createElement('div');
        name.className = 'message-name';
        name.textContent = 'BAWANGCERDAS AI sedang mengetik';

        const typing = document.createElement('div');
        typing.className = 'typing';

        for (let i = 0; i < 3; i++) {
            const dot = document.createElement('span');
            typing.appendChild(dot);
        }

        content.appendChild(name);
        content.appendChild(typing);

        row.appendChild(avatar);
        row.appendChild(content);

        chatBox.appendChild(row);
        scrollToBottom();

        return row;
    }

    async function sendMessage() {
        const message = input.value.trim();

        if (!message || isSending) {
            return;
        }

        isSending = true;
        sendBtn.disabled = true;

        addMessage(message, 'user');

        input.value = '';
        input.style.height = 'auto';

        const loading = addLoading();

        try {
            const response = await fetch("{{ route('chat-ai.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute('content')
                },
                body: JSON.stringify({
                    message: message
                })
            });

            const data = await response.json();

            console.log('Respons Chat AI:', data);

            if (!response.ok || !data.success) {
                throw new Error(
                    data.reply ||
                    data.message ||
                    `Server mengalami kesalahan (${response.status}).`
                );
            }

            if (!data.reply || !String(data.reply).trim()) {
                throw new Error('AI belum memberikan jawaban. Silakan coba kembali.');
            }

            loading.remove();
            addMessage(data.reply, 'ai');

        } catch (error) {
            console.error('Chat AI Error:', error);

            loading.remove();

            const errorBox = document.createElement('div');
            errorBox.className = 'error-message';
            errorBox.textContent =
                'Pesan belum berhasil diproses: ' + error.message;

            chatBox.appendChild(errorBox);
            scrollToBottom();

        } finally {
            isSending = false;
            sendBtn.disabled = false;
            input.focus();
        }
    }

    sendBtn.addEventListener('click', sendMessage);

    input.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    });

    input.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
    });

    document.querySelectorAll('.suggestion').forEach(button => {
        button.addEventListener('click', function() {
            if (isSending) return;

            input.value = this.dataset.question;
            sendMessage();
        });
    });

    clearBtn.addEventListener('click', function() {
        if (isSending) return;

        chatBox.innerHTML = '';

        const welcome = document.createElement('div');
        welcome.className = 'welcome';
        welcome.id = 'welcome';

        const icon = document.createElement('div');
        icon.className = 'welcome-icon';
        icon.innerHTML = '<img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="Logo BawangCerdas AI" class="logo-img">';

        const title = document.createElement('h2');
        title.textContent = 'Halo, Selamat Datang!';

        const description = document.createElement('p');
        description.textContent =
            'Saya BAWANGCERDAS AI. Saya siap membantu Anda memahami budidaya bawang merah, perawatan tanaman, hama, penyakit, dan informasi pertanian.';

        welcome.appendChild(icon);
        welcome.appendChild(title);
        welcome.appendChild(description);

        chatBox.appendChild(welcome);

        input.value = '';
        input.focus();
    });
</script>

</body>
</html>
