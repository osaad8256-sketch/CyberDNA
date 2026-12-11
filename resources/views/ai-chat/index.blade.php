@extends('layouts.app')

@section('title', __('messages.chat_title') . ' - CyberHeritage')

@section('content')
<style>
    /* ===== كل الـ CSS هنا ===== */
    .ai-chat-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8edf5 100%);
        min-height: 80vh;
        padding: 30px 0;
    }

    .chat-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 28px;
        box-shadow: 0 20px 80px rgba(0,0,0,0.06);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.3);
    }

    .chat-head {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        padding: 22px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .chat-head .left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .chat-head .left .avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow: 0 4px 20px rgba(192,57,43,0.2);
    }
    .chat-head .left .info h4 {
        color: #ffffff;
        font-weight: 700;
        font-size: 18px;
        margin: 0;
    }
    .chat-head .left .info p {
        color: rgba(255,255,255,0.35);
        font-size: 13px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .chat-head .left .info p .dot {
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%,100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }
    .chat-head .right button {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.3);
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .chat-head .right button:hover {
        background: rgba(255,255,255,0.08);
        color: #fff;
    }

    .chat-body {
        height: 420px;
        overflow-y: auto;
        padding: 25px 30px;
        background: #f8fafc;
        scroll-behavior: smooth;
    }
    .chat-body::-webkit-scrollbar {
        width: 4px;
    }
    .chat-body::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 10px;
    }

    .msg {
        margin-bottom: 18px;
        max-width: 80%;
        padding: 14px 20px;
        border-radius: 18px;
        font-size: 15px;
        line-height: 1.7;
        animation: fadeUp 0.3s ease both;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .msg.user {
        background: #c0392b;
        color: #ffffff;
        margin-left: auto;
        border-bottom-right-radius: 4px;
        box-shadow: 0 2px 12px rgba(192,57,43,0.12);
    }
    .msg.bot {
        background: #ffffff;
        color: #2d2d2d;
        margin-right: auto;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
    }
    .msg.bot .head {
        font-weight: 600;
        font-size: 12px;
        color: #c0392b;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .msg.bot .head .tag {
        background: rgba(192,57,43,0.06);
        padding: 1px 10px;
        border-radius: 50px;
        font-size: 9px;
        font-weight: 700;
        color: #c0392b;
    }
    .msg.bot .content {
        white-space: pre-line;
    }
    .msg.bot .content strong {
        color: #c0392b;
    }

    .typing-bubble {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #ffffff;
        border-radius: 18px;
        padding: 12px 20px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .typing-bubble .dots span {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #ccc;
        border-radius: 50%;
        margin: 0 2px;
        animation: bounce 1.4s infinite both;
    }
    .typing-bubble .dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-bubble .dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes bounce {
        0%,80%,100% { transform: scale(0.6); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }
    .typing-bubble .label {
        font-size: 13px;
        color: #aaa;
    }

    .welcome-box {
        text-align: center;
        padding: 30px 0;
    }
    .welcome-box .icon {
        font-size: 56px;
        margin-bottom: 10px;
    }
    .welcome-box h3 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
        font-size: 20px;
    }
    .welcome-box p {
        color: #aaa;
        margin: 4px 0 0;
        font-size: 15px;
    }

    .chat-footer {
        padding: 16px 30px 24px;
        background: #ffffff;
        border-top: 1px solid rgba(0,0,0,0.04);
    }
    .chat-footer .input-row {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f5f7fa;
        border-radius: 60px;
        padding: 4px 4px 4px 24px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }
    .chat-footer .input-row:focus-within {
        border-color: #c0392b;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(192,57,43,0.04);
    }
    .chat-footer .input-row input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 12px 0;
        font-size: 15px;
        color: #2d2d2d;
        outline: none;
    }
    .chat-footer .input-row input::placeholder {
        color: #bbb;
    }
    .chat-footer .input-row .btn-send {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #ffffff;
        border: none;
        border-radius: 60px;
        padding: 10px 28px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    .chat-footer .input-row .btn-send:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(192,57,43,0.2);
    }
    .chat-footer .input-row .btn-send:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .quick-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding: 12px 30px 0;
        background: #ffffff;
    }
    .quick-btns .btn-q {
        background: #f5f7fa;
        border: 1px solid #eee;
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 13px;
        color: #555;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .quick-btns .btn-q:hover {
        background: #c0392b;
        color: #ffffff;
        border-color: #c0392b;
        transform: scale(1.02);
    }
    .quick-btns .btn-q i {
        margin-left: 4px;
    }

    @media (max-width: 768px) {
        .chat-body { height: 320px; padding: 15px; }
        .msg { max-width: 95%; font-size: 14px; padding: 12px 16px; }
        .chat-head { padding: 16px 20px; }
        .chat-head .left .avatar { width: 40px; height: 40px; font-size: 18px; }
        .chat-head .left .info h4 { font-size: 16px; }
        .chat-footer { padding: 12px 16px 18px; }
        .chat-footer .input-row { padding: 3px 3px 3px 16px; }
        .chat-footer .input-row .btn-send { padding: 8px 18px; font-size: 13px; }
        .quick-btns { padding: 8px 16px 0; }
        .quick-btns .btn-q { font-size: 12px; padding: 4px 12px; }
    }
</style>

<div class="ai-chat-page">
    <div class="container">
        <div class="chat-wrapper">

            <!-- ===== رأس الشات ===== -->
            <div class="chat-head">
                <div class="left">
                    <div class="avatar">🤖</div>
                    <div class="info">
                        <h4>{{ __('messages.chat_title') }}</h4>
                        <p>
                            <span class="dot"></span>
                            {{ $greeting ?? __('messages.chat_online') }}
                        </p>
                    </div>
                </div>
                <div class="right">
                    <button onclick="clearChat()"><i class="fas fa-trash"></i> {{ __('messages.chat_clear') }}</button>
                </div>
            </div>

            <!-- ===== منطقة الرسائل ===== -->
            <div class="chat-body" id="chatMessages">
                <div class="welcome-box">
                    <div class="icon">🤖</div>
                    <h3>{{ __('messages.chat_welcome_title') }}</h3>
                    <p>{{ __('messages.chat_welcome_subtitle') }}</p>
                </div>
            </div>

            <!-- ===== الأزرار السريعة ===== -->
            <div class="quick-btns" id="suggestionsContainer">
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_cairo') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_cairo') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_luxor') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_luxor') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_aswan') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_aswan') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_families') }}')"><i class="fas fa-users"></i> {{ __('messages.chat_suggest_families') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_restaurants') }}')"><i class="fas fa-utensils"></i> {{ __('messages.chat_suggest_restaurants') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_prices') }}')"><i class="fas fa-ticket"></i> {{ __('messages.chat_suggest_prices') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_safety') }}')"><i class="fas fa-shield"></i> {{ __('messages.chat_suggest_safety') }}</button>
                <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_accessible') }}')"><i class="fas fa-wheelchair"></i> {{ __('messages.chat_suggest_accessible') }}</button>
            </div>

            <!-- ===== منطقة الإدخال ===== -->
            <div class="chat-footer">
                <div class="input-row">
                    <input type="text" id="userInput" placeholder="{{ __('messages.chat_placeholder') }}"
                           onkeypress="if(event.key==='Enter') sendMessage()">
                    <button class="btn-send" onclick="sendMessage()" id="sendBtn">
                        <i class="fas fa-paper-plane"></i> {{ __('messages.chat_send') }}
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
const chatMessages = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');

function sendMessage() {
    const message = userInput.value.trim();
    if (!message) return;

    addMessage('user', message);
    userInput.value = '';
    userInput.disabled = true;
    sendBtn.disabled = true;

    showTyping();

    fetch('{{ route("ai-chat.ask") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ question: message })
    })
    .then(response => response.json())
    .then(data => {
        removeTyping();
        userInput.disabled = false;
        sendBtn.disabled = false;
        userInput.focus();

        if (data.success) {
            addMessage('bot', data.answer);
            if (data.corrected) {
                addMessage('bot', '📝 {{ __('messages.chat_corrected') }}: ' + data.corrected);
            }
            if (data.suggestions && data.suggestions.length > 0) {
                updateSuggestions(data.suggestions);
            }
        } else {
            addMessage('bot', '⚠️ {{ __('messages.chat_error') }}');
        }
    })
    .catch(() => {
        removeTyping();
        userInput.disabled = false;
        sendBtn.disabled = false;
        addMessage('bot', '⚠️ {{ __('messages.chat_connection_error') }}');
    });
}

function addMessage(type, text) {
    const div = document.createElement('div');
    div.className = `msg ${type}`;

    if (type === 'bot') {
        div.innerHTML = `
            <div class="head">
                🤖 {{ __('messages.chat_assistant') }} <span class="tag">AI</span>
            </div>
            <div class="content">${text}</div>
        `;
    } else {
        div.innerHTML = text;
    }

    const welcome = chatMessages.querySelector('.welcome-box');
    if (welcome) welcome.remove();

    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTyping() {
    const div = document.createElement('div');
    div.className = 'msg bot';
    div.id = 'typingIndicator';
    div.innerHTML = `
        <div class="typing-bubble">
            <div class="dots"><span></span><span></span><span></span></div>
            <div class="label">{{ __('messages.chat_typing') }}</div>
        </div>
    `;
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTyping() {
    const el = document.getElementById('typingIndicator');
    if (el) el.remove();
}

function quickQuestion(text) {
    userInput.value = text;
    sendMessage();
}

function clearChat() {
    if (!confirm('{{ __('messages.chat_clear_confirm') }}')) return;

    chatMessages.innerHTML = `
        <div class="welcome-box">
            <div class="icon">🤖</div>
            <h3>{{ __('messages.chat_welcome_title') }}</h3>
            <p>{{ __('messages.chat_welcome_subtitle') }}</p>
        </div>
    `;

    document.getElementById('suggestionsContainer').innerHTML = `
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_cairo') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_cairo') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_luxor') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_luxor') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_aswan') }}')"><i class="fas fa-landmark"></i> {{ __('messages.chat_suggest_aswan') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_families') }}')"><i class="fas fa-users"></i> {{ __('messages.chat_suggest_families') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_restaurants') }}')"><i class="fas fa-utensils"></i> {{ __('messages.chat_suggest_restaurants') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_prices') }}')"><i class="fas fa-ticket"></i> {{ __('messages.chat_suggest_prices') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_safety') }}')"><i class="fas fa-shield"></i> {{ __('messages.chat_suggest_safety') }}</button>
        <button class="btn-q" onclick="quickQuestion('{{ __('messages.chat_suggest_accessible') }}')"><i class="fas fa-wheelchair"></i> {{ __('messages.chat_suggest_accessible') }}</button>
    `;
}

function updateSuggestions(suggestions) {
    const container = document.getElementById('suggestionsContainer');
    if (suggestions && suggestions.length > 0) {
        container.innerHTML = suggestions.map(s =>
            `<button class="btn-q" onclick="window.location.href='${s.link}'">${s.text}</button>`
        ).join('');
    }
}

window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const q = urlParams.get('q');
    if (q) {
        userInput.value = q;
        setTimeout(sendMessage, 300);
    }
};
</script>
@endsection