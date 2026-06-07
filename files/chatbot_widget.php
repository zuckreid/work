<!-- Chatbot Widget -->
<style>
#chatbot-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 55px;
    height: 55px;
    background: #25aae1;
    border-radius: 50%;
    cursor: pointer;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(37,170,225,0.5);
}
#chatbot-btn svg { width: 26px; height: 26px; fill: white; }
#chatbot-box {
    position: fixed;
    bottom: 95px;
    right: 30px;
    width: 320px;
    background: #1a1a2e;
    border-radius: 12px;
    z-index: 9999;
    display: none;
    flex-direction: column;
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
    overflow: hidden;
}
#chatbot-header {
    background: #25aae1;
    padding: 12px 16px;
    color: white;
    font-weight: bold;
    font-size: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
#chatbot-messages {
    height: 280px;
    overflow-y: auto;
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.chat-msg { padding: 8px 12px; border-radius: 10px; font-size: 13px; max-width: 85%; line-height: 1.4; }
.chat-msg.bot { background: #2a2a4a; color: #eee; align-self: flex-start; }
.chat-msg.user { background: #25aae1; color: white; align-self: flex-end; }
#chatbot-input-wrap {
    display: flex;
    border-top: 1px solid #2a2a4a;
    padding: 8px;
    gap: 6px;
}
#chatbot-input {
    flex: 1;
    background: #2a2a4a;
    border: none;
    border-radius: 8px;
    padding: 8px 12px;
    color: white;
    font-size: 13px;
    outline: none;
}
#chatbot-input::placeholder { color: #888; }
#chatbot-send {
    background: #25aae1;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    color: white;
    cursor: pointer;
    font-size: 13px;
}
</style>

<div id="chatbot-btn" onclick="toggleChat()">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
    </svg>
</div>

<div id="chatbot-box">
    <div id="chatbot-header">
        <span>🤖 Підтримка</span>
        <span onclick="toggleChat()" style="cursor:pointer;">✕</span>
    </div>
    <div id="chatbot-messages">
        <div class="chat-msg bot">Привіт! Я можу відповісти на ваші запитання. Напишіть щось 👋</div>
    </div>
    <div id="chatbot-input-wrap">
        <input id="chatbot-input" type="text" placeholder="Напишіть повідомлення..." onkeydown="if(event.key==='Enter') sendMsg()">
        <button id="chatbot-send" onclick="sendMsg()">➤</button>
    </div>
</div>

<script>
function toggleChat() {
    var box = document.getElementById('chatbot-box');
    box.style.display = box.style.display === 'flex' ? 'none' : 'flex';
}

function sendMsg() {
    var input = document.getElementById('chatbot-input');
    var text = input.value.trim();
    if (!text) return;

    addMsg(text, 'user');
    input.value = '';

    addMsg('...', 'bot', 'typing');

    fetch('/chat_proxy.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({text: text})
    })
    .then(r => r.json())
    .then(data => {
        removeTyping();
        addMsg(data.answer || 'Помилка', 'bot');
    })
    .catch(() => {
        removeTyping();
        addMsg('Помилка з\'єднання', 'bot');
    });
}

function addMsg(text, type, id) {
    var msgs = document.getElementById('chatbot-messages');
    var div = document.createElement('div');
    div.className = 'chat-msg ' + type;
    div.textContent = text;
    if (id) div.id = id;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function removeTyping() {
    var t = document.getElementById('typing');
    if (t) t.remove();
}
</script>