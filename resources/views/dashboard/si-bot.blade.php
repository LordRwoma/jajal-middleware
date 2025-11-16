@extends('layouts.dashboard')

@section('title', 'SiBot - Asisten Virtual')

@section('content')
    <div class="sibot-container">
        <div class="sibot-header">
            <div class="sibot-avatar">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="10" rx="2" />
                    <circle cx="12" cy="5" r="2" />
                    <path d="M12 7v4" />
                    <line x1="8" y1="16" x2="8" y2="16" />
                    <line x1="16" y1="16" x2="16" y2="16" />
                </svg>
            </div>
            <div>
                <h2 class="sibot-title">SiBot Assistant</h2>
                <p class="sibot-status">
                    <span class="status-dot"></span> Online
                </p>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="message bot-message">
                <div class="message-content">
                    Halo! Saya SiBot, asisten virtual Anda. Ada yang bisa saya bantu?
                </div>
                <span class="message-time">Just now</span>
            </div>
        </div>

        <div class="chat-input-container">
            <input type="text" class="chat-input" id="chatInput" placeholder="Ketik pesan Anda...">
            <button class="btn-send" id="btnSend">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="22" y1="2" x2="11" y2="13" />
                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                </svg>
            </button>
        </div>

        <div class="quick-questions">
            <p class="quick-title">Pertanyaan Cepat:</p>
            <button class="quick-btn">Cara memesan?</button>
            <button class="quick-btn">Harga cetak?</button>
            <button class="quick-btn">Jam operasional?</button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('SiBot script loaded');

        const chatMessages = document.getElementById('chatMessages');
        const chatInput    = document.getElementById('chatInput');
        const btnSend      = document.getElementById('btnSend');
        const quickBtns    = document.querySelectorAll('.quick-btn');

        if (!chatMessages || !chatInput || !btnSend) {
            console.error('Elemen SiBot tidak ditemukan di DOM');
            return;
        }

        function currentTime() {
            const now = new Date();
            return now.getHours().toString().padStart(2, '0') + ':' +
                now.getMinutes().toString().padStart(2, '0');
        }

        function appendMessage(text, sender = 'user') {
            const messageWrapper = document.createElement('div');
            messageWrapper.classList.add('message');
            messageWrapper.classList.add(sender === 'user' ? 'user-message' : 'bot-message');

            const content = document.createElement('div');
            content.classList.add('message-content');
            content.textContent = text;

            const time = document.createElement('span');
            time.classList.add('message-time');
            time.textContent = currentTime();

            messageWrapper.appendChild(content);
            messageWrapper.appendChild(time);
            chatMessages.appendChild(messageWrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function sendMessage(message) {
            if (!message) return;

            appendMessage(message, 'user');
            chatInput.value = '';
            chatInput.focus();

            const typingIndicator = document.createElement('div');
            typingIndicator.classList.add('message', 'bot-message');
            typingIndicator.id = 'typing-indicator';

            const typingContent = document.createElement('div');
            typingContent.classList.add('message-content');
            typingContent.textContent = 'SiBot sedang mengetik...';

            typingIndicator.appendChild(typingContent);
            chatMessages.appendChild(typingIndicator);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch("{{ route('sibot.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();

                typingIndicator.remove();

                if (data.ok) {
                    appendMessage(data.reply || 'Maaf, jawaban kosong.', 'bot');
                } else {
                    appendMessage('Terjadi error: ' + (data.error || 'Unknown error'), 'bot');
                }
            } catch (error) {
                typingIndicator.remove();
                appendMessage('Gagal menghubungi server: ' + error.message, 'bot');
            }
        }

        btnSend.addEventListener('click', () => {
            const message = chatInput.value.trim();
            if (!message) return;
            sendMessage(message);
        });

        chatInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const message = chatInput.value.trim();
                if (!message) return;
                sendMessage(message);
            }
        });

        quickBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const text = btn.textContent.trim();
                sendMessage(text);
            });
        });
    });
</script>
@endpush
