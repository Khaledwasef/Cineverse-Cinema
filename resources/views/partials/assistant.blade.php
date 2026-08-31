{{-- CINEVERSE AI Assistant — floating chat with voice input/output + safe actions.
     Include right before partials.swal-init (needs cineToast). --}}
@php
    $aiUser = auth()->user();
    $aiIsStaff = $aiUser && in_array($aiUser->role, ['admin', 'staff'], true);
@endphp

<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<style>
    /* =========================
       AI CHAT BUTTON
    ========================= */

    .ai-chat-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(45deg, #9C27B0, #e50914);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 10px 25px rgba(229, 9, 20, .4);
        cursor: pointer;
        z-index: 999;
        transition: .3s;
        border: none;
    }

    .ai-chat-btn:hover {
        transform: scale(1.1);
    }

    .ai-chat-btn.listening {
        animation: cvaiPulse 1.2s ease-in-out infinite;
    }

    @keyframes cvaiPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(229, 9, 20, .6); }
        50% { box-shadow: 0 0 0 16px rgba(229, 9, 20, 0); }
    }

    /* =========================
       AI CHAT WINDOW
    ========================= */

    .ai-chat-window {
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 380px;
        height: 540px;
        background: #111;
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 14px;
        display: none;
        flex-direction: column;
        z-index: 99999;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .8);
    }

    /* =========================
       CHAT HEADER
    ========================= */

    .chat-header {
        padding: 14px 16px;
        background: #1a1a1a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, .05);
    }

    .chat-title {
        font-family: 'Playfair Display', 'Cairo', serif;
        font-weight: 700;
        font-size: 15px;
        color: white;
    }

    .chat-title i {
        color: #e50914;
        margin-right: 6px;
    }

    .close-chat-btn {
        background: none;
        border: none;
        color: #aaa;
        cursor: pointer;
        font-size: 18px;
    }

    .chat-tool-btn {
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .1);
        color: #ddd;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        transition: .2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .chat-tool-btn:hover {
        color: #fff;
        border-color: #e50914;
    }

    .chat-tool-btn.on {
        background: #e50914;
        border-color: #e50914;
        color: #fff;
    }

    .chat-tool-btn.listening {
        background: #e50914;
        color: #fff;
        animation: cvaiPulse 1.2s ease-in-out infinite;
    }

    /* =========================
       QUICK CHIPS
    ========================= */

    .chat-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 10px 14px 0;
    }

    .chat-chip {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .1);
        color: #ccc;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        cursor: pointer;
        transition: .2s;
        font-family: inherit;
        white-space: nowrap;
    }

    .chat-chip:hover {
        border-color: #e50914;
        color: #fff;
        background: rgba(229, 9, 20, .12);
    }

    /* =========================
       CHAT MESSAGES
    ========================= */

    #chatMessages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        font-size: 13px;
    }

    #chatMessages::-webkit-scrollbar {
        width: 5px;
    }

    #chatMessages::-webkit-scrollbar-thumb {
        background: #444;
        border-radius: 10px;
    }

    .chat-message {
        padding: 11px 13px;
        border-radius: 10px;
        max-width: 85%;
        line-height: 1.7;
        word-wrap: break-word;
        overflow-wrap: anywhere;
        unicode-bidi: plaintext;
        margin-top: 10px;
    }

    .user-message {
        background: #e50914;
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 3px;
        border-top-right-radius: 10px;
    }

    .ai-message {
        background: rgba(255, 255, 255, .06);
        color: #ddd;
        align-self: flex-start;
        border-bottom-left-radius: 3px;
        border-top-left-radius: 10px;
    }

    .chat-message:first-child { margin-top: 0; }

    .user-message + .user-message,
    .ai-message + .ai-message {
        margin-top: 3px;
    }

    .user-message + .user-message { border-top-right-radius: 4px; }
    .ai-message + .ai-message { border-top-left-radius: 4px; }

    .chat-message[dir="rtl"] {
        direction: rtl;
        text-align: right;
        font-family: 'Cairo', 'Inter', sans-serif;
    }

    .chat-message[dir="ltr"] {
        direction: ltr;
        text-align: left;
        font-family: 'Inter', 'Cairo', sans-serif;
    }

    .ai-message p { margin: 0 0 10px; }
    .ai-message p:last-child { margin-bottom: 0; }
    .ai-message h1, .ai-message h2, .ai-message h3 {
        color: white;
        margin: 8px 0;
        font-size: 15px;
    }
    .ai-message strong { color: #fff; font-weight: 700; }
    .ai-message ul, .ai-message ol { margin: 8px 0; padding-inline-start: 20px; }
    .ai-message li { margin-bottom: 5px; }
    .ai-message code {
        background: rgba(255, 255, 255, .08);
        padding: 2px 5px;
        border-radius: 4px;
        color: #ffaaaa;
    }

    .typing-message {
        align-self: flex-start;
        color: #999;
        font-size: 12px;
        font-style: italic;
        margin-top: 10px;
    }

    .action-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        background: rgba(229, 9, 20, .12);
        border: 1px solid rgba(229, 9, 20, .4);
        color: #ffb9bd !important;
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 11px;
        cursor: pointer;
        transition: .2s;
    }

    .action-tag:hover {
        background: rgba(229, 9, 20, .25);
    }

    /* =========================
       CHAT INPUT
    ========================= */

    .chat-input-container {
        padding: 12px;
        border-top: 1px solid rgba(255, 255, 255, .05);
        display: flex;
        gap: 8px;
    }

    #chatInput {
        flex: 1;
        background: #1a1a1a;
        border: 1px solid rgba(255, 255, 255, .1);
        padding: 11px 12px;
        border-radius: 7px;
        color: white;
        outline: none;
        font-size: 13px;
        font-family: 'Inter', 'Cairo', sans-serif;
    }

    #chatInput:focus { border-color: #e50914; }

    #sendChatBtn, #micChatBtn {
        background: #e50914;
        color: white;
        border: none;
        min-width: 45px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 15px;
        transition: .2s;
    }

    #micChatBtn {
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .12);
        min-width: 42px;
    }

    #micChatBtn.listening {
        background: #e50914;
        animation: cvaiPulse 1.2s ease-in-out infinite;
    }

    #sendChatBtn:hover { background: #b20710; }
    #sendChatBtn:disabled, #chatInput:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 600px) {
        .ai-chat-window {
            width: calc(100% - 30px);
            right: 15px;
            height: 75vh;
            bottom: 90px;
        }

        .ai-chat-btn {
            right: 20px;
            bottom: 20px;
        }
    }
</style>

<button
    class="ai-chat-btn"
    id="openAiChat"
    title="{{ $aiIsStaff ? 'CINEVERSE AI Assistant (Admin)' : 'CINEVERSE AI Assistant' }}">

    <i class="fa-solid fa-robot"></i>

</button>

<div
    id="aiChatWindow"
    class="ai-chat-window">

    <!-- AUDIO HINT -->
    <audio
        id="cvaiBeep"
        preload="auto"
        style="display:none;"></audio>

    <!-- CHAT HEADER -->
    <div class="chat-header">

        <span class="chat-title">

            <i class="fa-solid fa-robot"></i>

            CINEVERSE AI

        </span>

        <div style="display:flex; align-items:center; gap:6px;">

            <button
                id="clearChatBtn"
                class="chat-tool-btn"
                title="مسح الدردشة">
                <i class="fa-solid fa-broom"></i>
            </button>

            <button
                id="speakToggleBtn"
                class="chat-tool-btn"
                title="قراءة الردود صوتيًا (TTS)">

                <i class="fa-solid fa-volume-high"></i>

            </button>

            <button
                id="closeAiChat"
                class="close-chat-btn"
                title="إغلاق">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

    </div>

    <!-- QUICK CHIPS -->
    <div id="chatQuickChips" class="chat-chips">

        @if($aiIsStaff)
            <button class="chat-chip" data-q="افتح صفحة الأفلام">📽️ Movies</button>
            <button class="chat-chip" data-q="افتح صفحة العروض">🕒 Showtimes</button>
            <button class="chat-chip" data-q="افتح صفحة الحجوزات">🎟️ Bookings</button>
            <button class="chat-chip" data-q="افتح صفحة الصالات">🏛️ Halls</button>
            <button class="chat-chip" data-q="افتح صفحة المستخدمين">👥 Users</button>
            <button class="chat-chip" data-q="ضيف فيلم جديد: Dune Part Three، خيال علمي، سينما أمريكي، المخرج Denis Villeneuve، مدة 178 دقيقة، تقييم 8.6، سنة 2026">➕ Add Movie</button>
        @else
            <button class="chat-chip" data-q="سجللي فيلم ممتع أتفرج عليه النهارده">🎬 اقترح فيلم</button>
            <button class="chat-chip" data-q="وريني عروض النهارده">🕒 عروض اليوم</button>
            <button class="chat-chip" data-q="عايز احجز فيلم أكشن">🎟️ حجز</button>
            <button class="chat-chip" data-q="ضيف فيلم من الأفلام عندك لستة المفضلة">❤️ Watchlist</button>
        @endif

    </div>

    <!-- CHAT MESSAGES -->
    <div id="chatMessages">

        <div
            class="chat-message ai-message"
            dir="auto">

            أهلاً بيك في <strong>CINEVERSE AI</strong>! 🎬🍿

            اسألني بالكتابة أو صوتيًا 🎤، وهعمللك المطلوب من غير ما تروح تتعب نفسك.

        </div>

    </div>

    <!-- CHAT INPUT -->
    <div class="chat-input-container">

        <input
            type="text"
            id="chatInput"
            dir="auto"
            placeholder="اكتب سؤالك أو اضغط المايك 🎤 ...">

        <button
            id="micChatBtn"
            title="إدخال صوتي">

            <i class="fa-solid fa-microphone"></i>

        </button>

        <button
            id="sendChatBtn"
            title="إرسال">

            <i class="fa-solid fa-paper-plane"></i>

        </button>

    </div>

</div>

<script>
    (function () {

        const BASE = "{{ url('/') }}";
        const CSRF = "{{ csrf_token() }}";

        const chatBtn = document.getElementById('openAiChat');
        const chatWindow = document.getElementById('aiChatWindow');
        const closeBtn = document.getElementById('closeAiChat');
        const sendBtn = document.getElementById('sendChatBtn');
        const micBtn = document.getElementById('micChatBtn');
        const speakBtn = document.getElementById('speakToggleBtn');
        const chatInput = document.getElementById('chatInput');
        const chatMessages = document.getElementById('chatMessages');
        const chips = document.querySelectorAll('.chat-chip');

        const STORE_OPEN = 'cvaiOpen';
        const STORE_MSG = 'cvaiHistory';
        const STORE_MAX = 60;

        let speakEnabled = false;
        try { speakEnabled = localStorage.getItem('cvaiSpeak') === '1'; } catch (e) {}
        if (speakEnabled) speakBtn.classList.add('on');

        let chatPromptResolve = null;
        let chatPromptActive = false;
        let currentAudio = null;

        /* =========================
           OPEN / CLOSE
        ========================= */

        chatBtn.addEventListener('click', () => {
            const show = chatWindow.style.display !== 'flex';
            chatWindow.style.display = show ? 'flex' : 'none';
            if (show) chatInput.focus();
            try { localStorage.setItem(STORE_OPEN, show ? '1' : '0'); } catch (e) {}
        });

        const clearChatBtn = document.getElementById('clearChatBtn');

        clearChatBtn.addEventListener('click', () => {
            localStorage.removeItem(STORE_MSG);
            chatMessages.innerHTML = `
                <div class="chat-message ai-message" dir="auto">
                    أهلاً بيك في <strong>CINEVERSE AI</strong>! 🎬🍿
                    اسألني بالكتابة أو صوتيًا 🎤، وهعمللك المطلوب من غير ما تروح تتعب نفسك.
                </div>
            `;
            if (currentAudio) { currentAudio.pause(); currentAudio = null; }
            if ('speechSynthesis' in window) { try { window.speechSynthesis.cancel(); } catch(e){} }
            cineToast('تم مسح الدردشة والبدء من جديد ✨', 'success');
        });

        closeBtn.addEventListener('click', () => {
            chatWindow.style.display = 'none';
            stopListening();
            if (currentAudio) { currentAudio.pause(); currentAudio = null; }
            window.speechSynthesis && window.speechSynthesis.cancel();
            if (chatPromptActive) {
                chatPromptActive = false;
                if (chatPromptResolve) chatPromptResolve(null);
                chatPromptResolve = null;
                chatInput.placeholder = 'اكتب سؤالك أو اضغط المايك 🎤 ...';
            }
            try { localStorage.setItem(STORE_OPEN, '0'); } catch (e) {}
        });

        /* =========================
           HELPERS
        ========================= */

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function saveHistory() {
            try {
                const items = [];
                chatMessages.querySelectorAll('.chat-message').forEach((n) => {
                    items.push({ t: n.classList.contains('user-message') ? 'user' : 'ai', text: n.getAttribute('data-raw') || '' });
                });
                localStorage.setItem(STORE_MSG, JSON.stringify(items.slice(-STORE_MAX)));
            } catch (e) {}
        }

        function restoreChat() {
            try {
                const raw = localStorage.getItem(STORE_MSG);
                if (raw) {
                    const items = JSON.parse(raw);
                    if (Array.isArray(items) && items.length > 0) {
                        chatMessages.innerHTML = ''; // Clear default welcome message
                        items.forEach((it) => {
                            if (it && it.text) addMessage(String(it.text), it.t === 'user' ? 'user' : 'ai');
                        });
                    }
                }
            } catch (e) {}
            try {
                if (localStorage.getItem(STORE_OPEN) === '1') {
                    chatWindow.style.display = 'flex';
                }
            } catch (e) {}
            saveHistory();

            try {
                if (speakEnabled && localStorage.getItem('cvaiSpeakPending') === '1') {
                    localStorage.setItem('cvaiSpeakPending', '0');
                    const last = chatMessages.querySelector('.chat-message.ai-message:last-of-type');
                    if (last) speak(last.getAttribute('data-raw') || '');
                }
            } catch (e) {}
        }

        function detectDirection(text) {
            return /[\u0600-\u06FF]/.test(text) ? 'rtl' : 'ltr';
        }

        function stripMarkdown(text) {
            return String(text)
                .replace(/```[\s\S]*?```/g, ' ')
                .replace(/<[^>]+>/g, ' ')
                .replace(/[#*`_>\[\]()~|!]/g, ' ')
                .replace(/\p{Extended_Pictographic}/gu, ' ')
                .replace(/[\u{FE0F}\u{200D}\u{2705}\u{2B50}\u{2764}]/gu, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function addMessage(text, type = 'ai') {
            const message = document.createElement('div');
            message.className = 'chat-message ' + (type === 'user' ? 'user-message' : 'ai-message');
            message.setAttribute('dir', 'auto');
            if (type === 'ai') {
                try {
                    message.innerHTML = window.marked ? marked.parse(text) : escapeHtml(String(text)).replace(/\n/g, '<br>');
                } catch (e) {
                    message.innerHTML = escapeHtml(String(text)).replace(/\n/g, '<br>');
                }
            } else {
                message.innerHTML = escapeHtml(text);
            }
            message.setAttribute('dir', detectDirection(text));
            message.setAttribute('data-raw', String(text));
            chatMessages.appendChild(message);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return message;
        }

        function showTyping() {
            const typing = document.createElement('div');
            typing.className = 'typing-message';
            typing.id = 'aiTyping';
            typing.innerHTML = '🤔 CINEVERSE AI is thinking...';
            chatMessages.appendChild(typing);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function removeTyping() {
            const t = document.getElementById('aiTyping');
            if (t) t.remove();
        }

        restoreChat();

        /* =========================
           TEXT-TO-SPEECH
        ========================= */

        let voicesCache = [];
        function refreshVoices() { try { voicesCache = window.speechSynthesis.getVoices() || []; } catch (e) { voicesCache = []; } }

        function pickVoice(lang) {
            if (!voicesCache.length) refreshVoices();
            let best = null, bestScore = -99;
            {
                const want = (lang || '').split('-')[0].toLowerCase();
                voicesCache.forEach((v) => {
                    const vl = (v.lang || '').toLowerCase();
                    const vn = (v.name || '').toLowerCase();
                    if (vl !== lang.toLowerCase() && vl.split('-')[0] !== want) return;
                    let s = vl === lang.toLowerCase() ? 100 : 60;
                    if (/salma|zeina|tariq|maged/.test(vn)) s += 60; // Microsoft/Google best Arabic voices
                    if (/google|natural|neural|online/.test(vn)) s += 40;
                    else if (/microsoft/.test(vn)) s += 20;
                    if (/hoda|naayf/.test(vn)) s -= 10; // Older robotic voices
                    if (/zira|david|mark|hazel|demo|ivan|sonoma|heera|geoffrey|susan/.test(vn)) s -= 25;
                    if (s > bestScore) { bestScore = s; best = v; }
                });
            }
            return best || voicesCache.find(v => (v.lang || '').toLowerCase() === (lang || '').toLowerCase()) || null;
        }

        if ('speechSynthesis' in window) {
            refreshVoices();
            window.speechSynthesis.onvoiceschanged = () => { refreshVoices(); };
            window.addEventListener('pagehide', () => {
                if (window.speechSynthesis.speaking || window.speechSynthesis.pending || speakBusy || speakQueue.length) {
                    try { localStorage.setItem('cvaiSpeakPending', '1'); } catch (e) {}
                }
                speakQueue = [];
                speakBusy = false;
            });
        }

        speakBtn.addEventListener('click', () => {
            speakEnabled = !speakEnabled;
            speakBtn.classList.toggle('on', speakEnabled);
            try { localStorage.setItem('cvaiSpeak', speakEnabled ? '1' : '0'); } catch (e) {}
            if (!speakEnabled) stopSpeaking();
        });

        let speakQueue = [];
        let speakBusy = false;

        function speak(text) {
            if (!speakEnabled || !('speechSynthesis' in window)) return;
            const clean = stripMarkdown(text);
            if (!clean) return;
            speakQueue.push(clean);
            flushSpeak();
        }

        function flushSpeak() {
            if (speakBusy || !speakQueue.length) return;
            speakBusy = true;
            const clean = speakQueue.shift();
            const isAr = /[\u0600-\u06FF]/.test(clean);

            const done = () => {
                speakBusy = false;
                if (speakQueue.length) flushSpeak();
                else try { localStorage.setItem('cvaiSpeakPending', '0'); } catch (e) {}
            };

            // Use Neural Cloud TTS from our backend proxy for Arabic
            if (isAr) {
                // Chunk text to avoid Google's length limits
                const chunks = clean.match(/.{1,150}(?:\s|$)|.{1,150}/g) || [];
                let i = 0;
                const playNextChunk = () => {
                    if (i >= chunks.length || !speakEnabled) { done(); return; }
                    const url = BASE + '/ai-chat/audio?text=' + encodeURIComponent(chunks[i]);
                    currentAudio = new Audio(url);
                    currentAudio.onended = () => { i++; playNextChunk(); };
                    currentAudio.onerror = () => { i++; playNextChunk(); };
                    currentAudio.play().catch(e => {
                        console.error('Online TTS Play Error:', e);
                        done();
                    });
                };
                console.log('🗣️ CINEVERSE AI Voice: Backend Cloud TTS (Arabic)');
                playNextChunk();
                return;
            }

            // Fallback to Web Speech API for English
            if (!('speechSynthesis' in window)) { done(); return; }
            
            const want = 'en-US';
            const utter = new SpeechSynthesisUtterance(clean);
            utter.lang = want;
            utter.rate = 1;
            utter.pitch = 1;
            const pick = pickVoice(want);
            if (pick) {
                utter.voice = pick;
                console.log('🗣️ CINEVERSE AI Voice Selected:', pick.name, pick.lang);
            } else {
                console.log('🗣️ CINEVERSE AI Voice Defaulted (No match found for', want, ')');
            }
            utter.onend = done;
            utter.onerror = done;
            window.speechSynthesis.speak(utter);
        }

        /* =========================
           VOICE INPUT (Web Speech API)
        ========================= */

        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        let recognition = null;
        let listening = false;

        function stopListening() {
            if (recognition) { try { recognition.stop(); } catch (e) {} }
            listening = false;
            micBtn.classList.remove('listening');
            chatBtn.classList.remove('listening');
        }

        function stopSpeaking() {
            speakQueue = [];
            speakBusy = false;
            if ('speechSynthesis' in window) {
                try { window.speechSynthesis.cancel(); } catch (e) {}
                try { localStorage.setItem('cvaiSpeakPending', '0'); } catch (e) {}
            }
        }

        function pickRecognitionLang() {
            const v = (chatInput.value || '').trim();
            if (!v) return 'ar-EG';
            return /[\u0600-\u06FF]/.test(v) ? 'ar-EG' : 'en-US';
        }

        micBtn.addEventListener('click', () => {
            if (listening) { stopListening(); return; }
            if (!SR) {
                cineToast('المتصفح ده مش بيدعم الإدخال الصوتي', 'error');
                return;
            }
            stopSpeaking();
            recognition = new SR();
            recognition.lang = pickRecognitionLang();
            recognition.interimResults = true;
            recognition.continuous = false;
            recognition.maxAlternatives = 3;

            recognition.onresult = (e) => {
                let finalText = '';
                let interimText = '';
                for (let i = 0; i < e.results.length; i++) {
                    const t = e.results[i][0].transcript;
                    if (e.results[i].isFinal) finalText += t;
                    else interimText = t;
                }
                chatInput.value = finalText || interimText;
            };

            recognition.onend = () => {
                stopListening();
                if (chatInput.value.trim()) sendMessage();
            };

            recognition.onerror = (e) => {
                stopListening();
                if (e.error === 'not-allowed' || e.error === 'service-not-allowed') {
                    cineToast('المايك محظور — سمح للوصول عشان تقدر تتكلم', 'error');
                } else if (e.error !== 'aborted' && e.error !== 'no-speech') {
                    cineToast('مقدرتش أسمعك، جرب تاني', 'error');
                }
            };

            listening = true;
            micBtn.classList.add('listening');
            chatBtn.classList.add('listening');
            try { recognition.start(); } catch (e) { stopListening(); }
        });

        /* =========================
           ACTIONS
        ========================= */

        function runAction(action) {
            if (!action || !action.type) return;

            function navigate(url, delayMs) {
                const isSpeaking = () => window.speechSynthesis && speakEnabled
                    && (window.speechSynthesis.speaking || window.speechSynthesis.pending || speakBusy || speakQueue.length);
                const MIN = delayMs || 0;
                const MAX = MIN + 12000;
                const start = Date.now();
                function go() { clearInterval(iv); clearTimeout(to); window.location.href = url; }
                const iv = setInterval(() => {
                    const el = Date.now() - start;
                    if ((el >= MIN && !isSpeaking()) || el >= MAX) go();
                }, 150);
                const to = setTimeout(go, MAX);
            }

            switch (action.type) {

                case 'open_movie':
                    cineToast('بفتح الفيلم...', 'info');
                    navigate(BASE + '/movie/' + action.movie_id, 0);
                    break;

                case 'showtimes':
                    const local = document.getElementById('schedule')
                        || document.getElementById('movies');
                    if (local) {
                        cineToast('بوريك العروض...', 'info');
                        local.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        window.location.href = BASE + '/visitor#movies';
                    }
                    break;

                case 'book_showtime': {
                    cineToast('جاري التحويل للحجز...', 'success');
                    navigate(BASE + '/book/showtime/' + action.showtime_id, 0);
                    break;
                }

                case 'toggle_watchlist': {
                    (async () => {
                        try {
                            const res = await fetch(BASE + '/watchlist/toggle', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': CSRF
                                },
                                body: JSON.stringify({ movie_id: action.movie_id })
                            });
                            const data = await res.json();
                            if (res.status === 401) {
                                Swal.fire({
                                    title: 'تسجيل الدخول مطلوب',
                                    html: data.message || 'سجل دخول أولًا عشان تدير المفضلة.',
                                    icon: 'warning',
                                    confirmButtonText: 'هروح أسجل دخول',
                                    showCancelButton: true,
                                    cancelButtonText: 'بعدين'
                                }).then((r) => {
                                    if (r.isConfirmed) window.location.href = BASE + '/login';
                                });
                            } else if (data.status === false) {
                                cineToast(data.message || 'حصلت مشكلة', 'error');
                            } else {
                                cineToast(data.message || (data.in_watchlist ? 'اتضافت' : 'اتشالت'), data.in_watchlist ? 'success' : 'info');
                            }
                        } catch (err) {
                            console.error(err);
                            cineToast('حدث خطأ في الاتصال بالخادم', 'error');
                        }
                    })();
                    break;
                }

                case 'admin_page': {
                    const url = action.page === 'dashboard' ? BASE + '/admin' : BASE + '/admin/' + action.page;
                    cineToast('بفتح ' + action.label + '...', 'info');
                    navigate(url, 0);
                    break;
                }

                case 'create_movie': {
                    const m = action.movie || {};
                    try { sessionStorage.setItem('cvaiCreateMovie', JSON.stringify(m)); } catch (e) {}
                    cineToast('بفتح صفحة إضافة الفيلم وهبدأ أملّي البيانات قدامك...', 'info');
                    setTimeout(() => { navigate(BASE + '/admin/movies/create', 0); }, 600);
                    break;
                }
            }
        }

        /* =========================
           SEND MESSAGE
        ========================= */

        async function sendMessage() {
            const text = chatInput.value.trim();
            if (!text) return;

            if (chatPromptActive) {
                chatPromptActive = false;
                const resolve = chatPromptResolve;
                chatPromptResolve = null;
                chatInput.placeholder = 'اكتب سؤالك أو اضغط المايك 🎤 ...';
                addMessage(text, 'user');
                chatInput.value = '';
                saveHistory();
                if (resolve) resolve(text);
                return;
            }

            addMessage(text, 'user');
            saveHistory();
            chatInput.value = '';
            sendBtn.disabled = true;
            chatInput.disabled = true;
            showTyping();

            try {
                // Get last 10 messages (excluding the one just added which is at the end)
                const historyElements = Array.from(chatMessages.querySelectorAll('.chat-message')).slice(-11, -1);
                const historyContext = historyElements.map(n => {
                    return (n.classList.contains('user-message') ? 'User: ' : 'AI: ') + (n.getAttribute('data-raw') || '');
                }).join('\n\n');

                const res = await fetch(BASE + '/ai-chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({ message: text, history: historyContext })
                });

                const data = await res.json();
                removeTyping();

                if (!res.ok) {
                    addMessage(data.reply || data.message || 'Sorry, something went wrong. Please try again.', 'ai');
                    speak(data.reply || data.message || 'Sorry, something went wrong.');
                    saveHistory();
                    return;
                }

                try { addMessage(data.reply || '...', 'ai'); }
                catch (e) { console.error('AI render error:', e); }

                speak(data.reply || '');

                if (data.action) {
                    try { runAction(data.action); }
                    catch (e) { console.error('AI action error:', e); }
                }

            } catch (error) {
                console.error('AI Chat Error:', error);
                removeTyping();
                addMessage('⚠️ Sorry, I could not connect to the AI assistant. Please try again.', 'ai');
            } finally {
                sendBtn.disabled = false;
                chatInput.disabled = false;
                chatInput.focus();
                saveHistory();
            }
        }

        sendBtn.addEventListener('click', sendMessage);

        chatInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                if (chatPromptActive) return;
                chatInput.value = chip.getAttribute('data-q') || '';
                if (chatWindow.style.display !== 'flex') {
                    chatWindow.style.display = 'flex';
                    try { localStorage.setItem(STORE_OPEN, '1'); } catch (e) {}
                }
                sendMessage();
            });
        });

        /* =========================
           AUTO-FILL CREATE PAGE (interactive)
        ========================= */

        const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

        function matchSelect(sel, val) {
            if (!val) return false;
            const opts = Array.from(sel.options).filter(o => o.value && o.text);
            const v = String(val).trim();
            const norm = (s) => s.trim().toLowerCase().replace(/\s+/g, ' ');
            let o = opts.find(x => norm(x.value) === norm(v)) || opts.find(x => norm(x.text) === norm(v));
            if (!o) {
                const slug = {
                    'science fiction': 'sci-fi', 'sci fi': 'sci-fi', 'scifi': 'sci-fi',
                    'خيال علمي': 'sci-fi', 'خيال علمى': 'sci-fi',
                    'اكشن': 'action', 'أكشن': 'action', 'مغامرة': 'action', 'مغامرات': 'action',
                    'كوميدي': 'comedy', 'كوميدى': 'comedy',
                    'دراما': 'drama',
                    'رعب': 'horror',
'اثارة': 'thriller', 'إثارة': 'thriller'
                };
                const k = norm(v);
                for (const [kw, value] of Object.entries(slug)) {
                    if (k.indexOf(kw) >= 0) { o = opts.find(x => x.value === value); if (o) break; }
                }
            }
            if (o) { sel.value = o.value; sel.dispatchEvent(new Event('change', { bubbles: true })); return true; }
            return false;
        }

        function flashField(el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.style.transition = 'box-shadow .2s ease';
            el.style.boxShadow = '0 0 0 3px rgba(229,9,20,.4)';
            setTimeout(() => { el.style.boxShadow = ''; }, 950);
        }

        async function typeInto(el, val) {
            const s = String(val);
            const step = Math.max(3, Math.min(18, 800 / Math.max(s.length, 1)));
            el.focus();
            el.value = '';
            for (let i = 0; i <= s.length; i++) {
                el.value = s.slice(0, i);
                await sleep(step);
            }
            el.dispatchEvent(new Event('input', { bubbles: true }));
            flashField(el);
            await sleep(260);
        }

        function showFillBanner(text) {
            if (document.getElementById('aiFillBanner')) return;
            const b = document.createElement('div');
            b.id = 'aiFillBanner';
            b.style.cssText = 'position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:99999;background:#e50914;color:#fff;padding:10px 18px;border-radius:999px;font-size:14px;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.35);display:flex;gap:8px;align-items:center;direction:rtl;max-width:92vw;text-align:center;';
            b.innerHTML = '<span>🤖</span><span>' + escapeHtml(text) + '</span>';
            document.body.appendChild(b);
        }

        function hideFillBanner() {
            const b = document.getElementById('aiFillBanner');
            if (b) b.remove();
        }

        function askInChat(label, optionsText) {
            if (chatWindow.style.display !== 'flex') {
                chatWindow.style.display = 'flex';
                try { localStorage.setItem(STORE_OPEN, '1'); } catch (e) {}
            }
            const msg = '🤖 محتاج أعرف: **' + label + '**'
                + (optionsText ? '\n\nالخيارات المتاحة: ' + optionsText : '')
                + '\n\nاكتب إجابتك هنا 👇 أو اضغط المايك 🎤';
            addMessage(msg, 'ai');
            saveHistory();
            speak('محتاج أعرف: ' + label.replace(/[؟?].*$/, ''));
            chatInput.placeholder = 'اكتب إجابتك هنا أو اضغط المايك 🎤...';
            chatInput.focus();
            return new Promise((resolve) => {
                chatPromptResolve = resolve;
                chatPromptActive = true;
            });
        }

        async function askMissing(field) {
            const el = document.querySelector('[name="' + field.key + '"]');
            const isSelect = el && el.tagName === 'SELECT';
            const opts = isSelect ? Array.from(el.options).filter(o => o.value && o.text).map(o => o.text) : [];
            const meta = {
                title: 'اسم الفيلم',
                release_date: 'تاريخ العرض (بصيغة YYYY-MM-DD)',
                duration: 'مدة الفيلم بالدقايق',
                genre: 'نوع الفيلم',
                description: 'وصف قصير للفيلم',
                status: 'حالة الفيلم'
            }[field.key] || field.label;
            const answer = await askInChat(meta, opts.join('، '));
            if (!answer || !String(answer).trim()) return false;
            if (el) {
                if (isSelect) {
                    if (matchSelect(el, answer)) { flashField(el); return true; }
                    for (let i = 0; i < 2; i++) {
                        const again = await askInChat('معلش، اللي كتبته مش من الخيارات — اختار واحد من دول: ' + opts.join('، '));
                        if (again && matchSelect(el, again)) { flashField(el); return true; }
                    }
                    return false;
                }
                el.value = String(answer).slice(0, 1000);
                el.dispatchEvent(new Event('input', { bubbles: true }));
                flashField(el);
                return true;
            }
            return false;
        }

        async function runAutoFillCreate() {
            const titleEl = document.querySelector('input[name="title"]');
            if (!titleEl) return;
            if (titleEl.value && titleEl.value.trim()) return;
            let movie = null;
            try { movie = JSON.parse(sessionStorage.getItem('cvaiCreateMovie') || 'null'); } catch (e) { movie = null; }
            if (!movie || typeof movie !== 'object') return;
            sessionStorage.removeItem('cvaiCreateMovie');

            showFillBanner('هبدأ أملّي بيانات الفيلم قدامك دلوقتي...');
            await sleep(450);

            const fill = async (key, val) => {
                const el = document.querySelector('[name="' + key + '"]');
                if (!el) return;
                if (el.tagName === 'SELECT') {
                    matchSelect(el, val);
                    flashField(el);
                    await sleep(240);
                } else if (el.type === 'date') {
                    el.value = String(val);
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                    flashField(el);
                    await sleep(240);
                } else if (el.type === 'number') {
                    el.value = String(val).replace(/[^0-9.]/g, '');
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                    flashField(el);
                    await sleep(240);
                } else {
                    await typeInto(el, val);
                }
            };

            const total = [
                ['title', movie.title],
                ['release_date', movie.release_date],
                ['genre', movie.genre],
                ['duration', movie.duration],
            ].filter(p => p[1] !== undefined && p[1] !== null && String(p[1]).trim() !== '');
            for (const [k, v] of total) await fill(k, v);

            const optional = [
                ['original_title', movie.original_title],
                ['language', movie.language],
                ['rating', movie.rating],
                ['age_rating', movie.age_rating],
                ['country', movie.country],
                ['director', movie.director],
                ['cast', movie.cast],
                ['trailer_url', /^https?:\/\/.+/i.test(String(movie.trailer_url || '')) ? movie.trailer_url : ''],
            ].filter(p => p[1] !== undefined && p[1] !== null && String(p[1]).trim() !== '');
            for (const [k, v] of optional) await fill(k, v);

            const desc = movie.description && String(movie.description).trim()
                ? String(movie.description)
                : 'فيلم "' + String(movie.title || '') + '" من إنتاج Cineverse — القصة والتفاصيل كاملة في الصالة.';
            await fill('description', desc);

            const statusEl = document.querySelector('select[name="status"]');
            if (statusEl && !statusEl.value) {
                statusEl.value = 'showing';
                statusEl.dispatchEvent(new Event('change', { bubbles: true }));
            }

            const required = [
                { key: 'title', label: 'اسم الفيلم' },
                { key: 'release_date', label: 'تاريخ العرض (YYYY-MM-DD)' },
                { key: 'duration', label: 'مدة الفيلم بالدقايق' },
                { key: 'genre', label: 'نوع الفيلم' },
            ];
            for (const f of required) {
                const el = document.querySelector('[name="' + f.key + '"]');
                if (el && !String(el.value).trim()) await askMissing(f);
            }

            hideFillBanner();

            const form = titleEl.closest('form');
            const ok = await Swal.fire({
                title: '🤖 كمّلت التعبئة!',
                text: 'خليني أضيف الفيلم ده؟',
                icon: 'success',
                showCancelButton: true,
                confirmButtonText: 'أضف',
                cancelButtonText: 'شوف الفورم الأول'
            });
            if (!ok.isConfirmed) return;
            if (!form.checkValidity()) {
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) { flashField(firstInvalid); firstInvalid.focus(); }
                Swal.fire({
                    title: 'فيه حقول ناقصة',
                    text: 'الحقول اللي صحّتها لأ هتتلوّن — كمّلها وإلا سلّم على اللي جاهز.',
                    icon: 'warning',
                    confirmButtonText: 'تمام'
                });
                return;
            }
            const saveBtn = form.querySelector('.save-btn') || form.querySelector('button[type="submit"]');
            if (saveBtn) saveBtn.click();
        }

        runAutoFillCreate();

    })();
</script>