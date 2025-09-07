<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>English Teacher Chatbot</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.0/dist/tailwind.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
  <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/4712/4712027.png">
  <style>
    body { font-family: "Inter", sans-serif; }
    .chatbot-btn {
      position: fixed; right: 30px; bottom: 38px; z-index: 99; background: #3B9AE1; border-radius: 50%; padding: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.12);
      transition: box-shadow .2s;
    }
    .chatbot-btn img { width: 38px; height: 38px; }
    .chatbot-btn:hover { box-shadow: 0 2px 24px rgba(59,154,225,.13); }
    .chatbot-overlay {
      display: none; position: fixed; z-index: 99999; left: 0; top: 0; width: 100vw; height: 100vh; background: rgba(34,34,34,.07);
      align-items: center; justify-content: center;
    }
    .chatbot-window {
      background: #fff; border-radius: 22px; box-shadow: 0 4px 24px rgba(34,34,34,.15);
      width: 98vw; max-width: 480px; min-width: 320px; overflow: hidden;
      min-height: 80vh; height: 92vh; display: flex; flex-direction: column;
      position: fixed; left: 50%; top: 50%; transform: translate(-50%,-50%);
    }
    .chatbot-header {
      background: #3B9AE1; color: #fff; font-weight: 700; font-size: 1.16em; padding: 12px 18px; display: flex; align-items: center; gap: 10px;
      border-radius: 22px 22px 0 0;
      cursor: grab;
      user-select: none;
      min-height: 54px;
    }
    .chatbot-header img { width: 28px; height: 28px; border-radius: 50%; }
    .chatbot-close { margin-left:auto; background:none; border:none; color:#fff; font-size:1.7em; cursor:pointer; }
    .chatbot-body {
      flex:1; padding: 16px 10px 10px 10px; overflow-y: auto; font-size: 1em;
      background: #f7fafc;
      box-sizing: border-box;
      max-height: calc(100vh - 180px);
    }
    .chatbot-msg { margin: 0 0 10px 0; word-break: break-word; }
    .chatbot-msg.bot { background: #e6f0fa; color: #222; border-radius: 11px 11px 11px 4px; padding: 11px 13px; max-width: 95%; }
    .chatbot-msg.user { background: #f2f2f2; text-align: right; color: #3B9AE1; border-radius: 11px 11px 4px 11px; padding: 11px 13px; max-width: 95%; margin-left:auto; }
    .chatbot-footer { display: flex; align-items: center; border-top: 1px solid #eee; background: #fff; padding: 8px 12px; min-height: 60px;}
    .chatbot-input { flex:1; border-radius: 8px; border:1px solid #d2e3f7; padding: 7px 12px; margin-left:6px; margin-right:6px; font-size:1em;}
    .chatbot-send, .chatbot-mic-btn {
      background: none; border: none; color: #3B9AE1; font-size: 1.5em; cursor: pointer;
      transition: color .2s;
    }
    .chatbot-send:hover, .chatbot-mic-btn:hover { color: #399d74; }
    .chatbot-mic-btn .mic-dot {
      display: inline-block; width: 7px; height: 7px; background: #3B9AE1; border-radius: 50%; margin-left: 2px;
      vertical-align: middle; opacity: .5;
    }
    .chatbot-mic-btn.recording .mic-dot { background: #f75; opacity: 1; animation: blinker .7s infinite alternate; }
    @keyframes blinker { 0% { opacity:1; } 100% { opacity:.3; } }
    .material-icons { font-family: 'Material Icons'; font-style: normal; font-weight: normal; font-size: 1.24em; }
    .voice-select-area {
      background: #f4faff; padding: 8px 12px; display: flex; align-items: center; gap: 8px; border-bottom: 1px solid #e9e9e9;
    }
    .voice-select-label { color: #3B9AE1; font-weight: 600; font-size: 1em; margin-right: 7px;}
    .voice-select { flex:1; border-radius: 6px; border: 1px solid #c5def7; padding: 6px 10px; color: #264d6a; font-size: 1em;}
    .chatbot-clear-btn {
      background: #f75; color: #fff; border:none; border-radius:7px; padding:7px 14px; font-weight:600; cursor:pointer;
      margin-left: 10px;
      transition: background .2s;
    }
    .chatbot-clear-btn:hover { background: #e33; }
    @media (max-width: 600px){
      .chatbot-window { min-width:100vw; max-width:100vw; height:98vh; }
      .chatbot-body { max-height: calc(100vh - 170px);}
    }
  </style>
</head>
<body class="relative">
  <main class="flex flex-col items-center justify-center min-h-screen hero-content">
    <div class="floating-card animate__animated animate__fadeInDown">
      <img src="https://cdn-icons-png.flaticon.com/512/4712/4712027.png" alt="English Chatbot Logo" class="mx-auto mb-6 w-32 rounded-full border-4 border-white shadow-2xl">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-[#222] tracking-tight mb-3 leading-tight drop-shadow-lg">
        Real-Time English Teacher<br> <span class="text-[#3B9AE1]">Powered by AI</span>
      </h1>
      <p class="text-lg md:text-xl text-zinc-600 mb-7 font-medium max-w-xl mx-auto">
        Practice and improve your English by speaking, listening, and chatting with an AI teacher. Get real corrections, guidance, and confidence!
      </p>
    </div>
  </main>
  <button class="chatbot-btn" id="openChatbot" title="English Teacher Chat">
    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712027.png" alt="Chatbot Icon">
  </button>
  <div class="chatbot-overlay" id="chatbotOverlay">
    <div class="chatbot-window" id="chatbotWindow">
      <div class="voice-select-area">
        <span class="voice-select-label">Bot Voice:</span>
        <select id="voiceModelSelect" class="voice-select">
          <option value="alice">Alice (Friendly Female)</option>
          <option value="alexa">Alexa (Clear Female)</option>
          <option value="damian">Damian (Deep Male)</option>
          <option value="neutral">Neutral (Default)</option>
          <option value="random">Random (Any English)</option>
        </select>
        <select id="voiceSelect" class="voice-select" style="max-width:180px;"></select>
        <button type="button" class="chatbot-clear-btn" id="clearChatbotBtn" title="Clear Conversation">Clear Chat</button>
      </div>
      <div class="chatbot-header" id="chatbotHeader">
        <img src="https://cdn-icons-png.flaticon.com/512/4712/4712027.png" alt="Bot">
        English Teacher Bot
        <button class="chatbot-close" id="closeChatbot" title="Close">&times;</button>
      </div>
      <div class="chatbot-body" id="chatbotBody">
        <div class="chatbot-msg bot">
          Hello! 👋 I am your AI English teacher.<br>
          Let's practice English conversation.<br>
          <span style="font-size:0.98em;color:#3B9AE1;">
            (Try: "How are you?", "My name is John", "Correct my sentence", "Ask me a question")
          </span>
        </div>
      </div>
      <form class="chatbot-footer" id="chatbotForm" autocomplete="off">
        <button type="button" class="chatbot-mic-btn" id="chatbotMicBtn" title="Voice input" aria-label="Voice input">
          <span class="material-icons">mic</span>
          <span class="mic-dot"></span>
        </button>
        <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Type or speak your answer..." required autocomplete="off" />
        <button type="submit" class="chatbot-send" id="chatbotSend" title="Send">
          <span class="material-icons">send</span>
        </button>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Chatbot overlay + API integration
    const btn = document.getElementById('openChatbot');
    const overlay = document.getElementById('chatbotOverlay');
    const closeBtn = document.getElementById('closeChatbot');
    const body = document.getElementById('chatbotBody');
    const form = document.getElementById('chatbotForm');
    const input = document.getElementById('chatbotInput');
    const sendBtn = document.getElementById('chatbotSend');
    const micBtn = document.getElementById('chatbotMicBtn');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotHeader = document.getElementById('chatbotHeader');
    const clearBtn = document.getElementById('clearChatbotBtn');
    // Voice Model selector
    const voiceModelSelect = document.getElementById('voiceModelSelect');
    const voiceSelect = document.getElementById('voiceSelect');
    let voices = [], selectedVoice = null, currentVoiceModel = 'alice';

    // Web Speech API voices load
    function loadVoices() {
      voices = window.speechSynthesis.getVoices().filter(v => v.lang.startsWith("en"));
      voiceSelect.innerHTML = "";
      voices.forEach((voice, i) => {
        let opt = document.createElement("option");
        opt.value = i;
        opt.text = `${voice.name} (${voice.lang})${voice.default ? ' [default]' : ''}`;
        voiceSelect.appendChild(opt);
      });
      if (voices.length) selectedVoice = voices[voiceSelect.value] || voices[0];
    }
    if (typeof speechSynthesis !== "undefined") {
      window.speechSynthesis.onvoiceschanged = loadVoices;
      loadVoices();
    }
    voiceSelect.onchange = function() {
      selectedVoice = voices[this.value];
      localStorage.setItem('en_teacher_selectedVoice', this.value);
    };

    // Sound models mapping (simulate personalities and voice picks)
    const soundModels = {
      alice:  {desc:"Friendly female", voiceHint:/female|woman|girl|sophie|susan|serena|alice|emma|olivia|victoria/i, pitch:1.2, rate:1.08},
      alexa:  {desc:"Clear female",    voiceHint:/alexa|female|woman|girl|victoria|karen|emma|samantha|olivia/i, pitch:1.1, rate:1.02},
      damian: {desc:"Deep male",       voiceHint:/damian|deep|matthew|fred|alex|daniel|george|male|paul|john|brian/i, pitch:0.85, rate:0.96},
      neutral:{desc:"Neutral",         voiceHint:/.*/, pitch:1.0, rate:1.0},
      random: {desc:"Random (Any)",    voiceHint:/.*/, pitch:1.0, rate:1.0}
    };

    voiceModelSelect.onchange = function() {
      currentVoiceModel = this.value;
      pickVoiceForModel();
    };
    function pickVoiceForModel() {
      if (!voices.length) return;
      if (currentVoiceModel === "random") {
        const index = Math.floor(Math.random() * voices.length);
        selectedVoice = voices[index];
        voiceSelect.value = index;
        return;
      }
      let hint = soundModels[currentVoiceModel].voiceHint;
      let foundVoice = voices.find(v => hint.test(v.name));
      if(foundVoice) selectedVoice = foundVoice;
      for(let i=0;i<voices.length;i++) {
        if(voices[i]===selectedVoice) voiceSelect.value=i;
      }
    }

    // If user previously picked voice, restore it
    window.onload = function() {
      resizeChatbot();
      loadVoices();
      pickVoiceForModel();
      if (localStorage.getItem('en_teacher_selectedVoice')) {
        const idx = localStorage.getItem('en_teacher_selectedVoice');
        if (voiceSelect.options[idx]) {
          voiceSelect.value = idx;
          selectedVoice = voices[idx];
        }
      }
    };

    // Responsive Chatbot
    function resizeChatbot() {
      chatbotWindow.style.height = (window.innerHeight * 0.98) + "px";
      chatbotWindow.style.width = (window.innerWidth < 500 ? "100vw" : "98vw");
    }
    window.addEventListener('resize', resizeChatbot);

    // History
    function saveHistory(history) {
      localStorage.setItem('english_chat_history', JSON.stringify(history));
    }
    function loadHistory() {
      let h = [];
      try {
        h = JSON.parse(localStorage.getItem('english_chat_history')) || [];
      } catch(e) {}
      return Array.isArray(h) ? h : [];
    }

    // System prompt
    const englishSystemPrompt = {
      "role": "system",
      "content": `You are a professional, friendly English teacher chatbot.
You help users practice and learn English by asking questions, correcting mistakes, and explaining grammar or vocabulary as needed.
Always speak in clear, simple, spoken English sentences.
Guide the user through conversation, encourage them, and correct their mistakes gently.
If their answer is wrong, show the correct answer and explain why.
Ask follow-up questions to keep the lesson going.
Never say "I didn't understand"; instead, ask them to repeat or clarify politely.
Always keep the lesson positive and helpful.`
    };

    let conversationHistory = loadHistory();
    if (!conversationHistory.length || conversationHistory[0].role !== "system") {
      conversationHistory = [englishSystemPrompt];
      saveHistory(conversationHistory);
    }

    function renderHistory() {
      body.innerHTML = '';
      for (const msg of conversationHistory) {
        if (msg.role === "system") continue;
        const div = document.createElement('div');
        div.className = 'chatbot-msg ' + (msg.role === "assistant" ? "bot" : "user");
        div.innerHTML = (msg.role === "assistant" ? formatAIAnswer(msg.content) : msg.content);
        body.appendChild(div);
      }
      if (!conversationHistory.find(m => m.role === "assistant")) {
        const firstGreeting = document.createElement('div');
        firstGreeting.className = 'chatbot-msg bot';
        firstGreeting.innerHTML = `Hello! 👋 I am your AI English teacher.<br>
          Let's practice English conversation.<br>
          <span style="font-size:0.98em;color:#3B9AE1;">
            (Try: "How are you?", "My name is John", "Correct my sentence", "Ask me a question")
          </span>`;
        body.appendChild(firstGreeting);
      }
      body.scrollTop = body.scrollHeight;
    }
    renderHistory();

    btn.onclick = () => { 
      overlay.style.display = 'flex';
      resizeChatbot();
      setTimeout(() => input.focus(), 120); 
      renderHistory();
    };
    closeBtn.onclick = () => { overlay.style.display = 'none'; input.value=''; }
    overlay.onclick = e => { if (e.target === overlay) overlay.style.display = 'none'; }
    input.onkeydown = e => { if (e.key === "Enter" && !e.shiftKey) { form.dispatchEvent(new Event('submit')); return false; } };

    function formatAIAnswer(text) {
      let html = text.replace(/\*\*([^*]+)\*\*/g, "<b>$1</b>");
      html = html.replace(/\r\n/g, "\n");
      html = html.split(/\n\s*\n/).map(para =>
        `<p>${para.replace(/\n/g, '<br>')}</p>`
      ).join('');
      return html;
    }

    // Web Speech API: Speak bot message
    function speakBot(text) {
      if ('speechSynthesis' in window && typeof text === "string" && text.trim().length > 0) {
        let utterance = new window.SpeechSynthesisUtterance(text);
        utterance.lang = "en-US";
        // Set voice model params
        let vm = soundModels[currentVoiceModel] || soundModels['neutral'];
        utterance.pitch = vm.pitch;
        utterance.rate = vm.rate;
        utterance.voice = selectedVoice || voices[0];
        window.speechSynthesis.cancel(); // Stop previous
        window.speechSynthesis.speak(utterance);
      }
    }

    let awaitingResponse = false;
    form.onsubmit = async function(e) {
      e.preventDefault();
      if (awaitingResponse) return;
      const question = input.value.trim();
      if (!question) return;
      const userMsg = document.createElement('div');
      userMsg.className = 'chatbot-msg user';
      userMsg.innerText = question;
      body.appendChild(userMsg);
      body.scrollTop = body.scrollHeight;
      input.value = '';

      conversationHistory.push({role: "user", content: question});
      saveHistory(conversationHistory);

      const botMsg = document.createElement('div');
      botMsg.className = 'chatbot-msg bot';
      botMsg.innerHTML = '<span style="color:#3B9AE1;">...</span>';
      body.appendChild(botMsg);
      body.scrollTop = body.scrollHeight;
      awaitingResponse = true;
      sendBtn.disabled = true;
      micBtn.disabled = true;

      // LIMIT HISTORY SENT TO API
      let apiHistory = [englishSystemPrompt];
      let msgs = conversationHistory.filter(msg => msg.role !== "system");
      // Remove any extra properties (ttsUrl etc)
      msgs = msgs.map(msg => ({role: msg.role, content: msg.content}));
      apiHistory = apiHistory.concat(msgs.slice(-12)); // last 12 user/assistant messages

      try {
        const resp = await fetch('llama_api.php', {
          method: 'POST',
          headers: { 'Content-Type':'application/json' },
          body: JSON.stringify({ messages: apiHistory })
        });
        const data = await resp.json();
        let answer = '';
        if (data && data.message) {
          answer = data.message;
        } else if (data && data.text) {
          answer = data.text;
        } else if (typeof data === "string") {
          answer = data;
        } else if (data.raw) {
          answer = data.raw;
        } else if (data.error) {
          if (String(data.error).includes('413')) {
            answer = "Your chat history is too long for the server. Please clear the chat by clicking 'Clear Chat' and try again!";
          } else {
            answer = "Sorry, I couldn't get an answer: " + data.error;
          }
        }
        if (!answer) answer = "Sorry, I couldn't find an answer. Try rephrasing or ask about another topic!";
        botMsg.innerHTML = formatAIAnswer(answer.trim());
        conversationHistory.push({role: "assistant", content: answer.trim()});
        saveHistory(conversationHistory);
        speakBot(answer.trim());
      } catch (err) {
        botMsg.innerText = "Sorry, I had trouble processing your request. Please try again!";
      }
      awaitingResponse = false;
      sendBtn.disabled = false;
      micBtn.disabled = false;
      body.scrollTop = body.scrollHeight;
    };

    // CLEAR CONVERSATION
    clearBtn.onclick = function() {
      conversationHistory = [englishSystemPrompt];
      saveHistory(conversationHistory);
      renderHistory();
      input.value = '';
      window.speechSynthesis.cancel();
    };

    // Draggable window logic
    (function() {
      let isDragging = false, offsetX = 0, offsetY = 0, startX, startY;
      let origLeft, origTop;
      chatbotHeader.addEventListener('mousedown', function(e) {
        e.preventDefault();
        isDragging = true;
        chatbotWindow.style.transition = 'none';
        const rect = chatbotWindow.getBoundingClientRect();
        origLeft = rect.left;
        origTop = rect.top;
        startX = e.clientX;
        startY = e.clientY;
        document.body.style.userSelect = 'none';
      });
      document.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        let dx = e.clientX - startX;
        let dy = e.clientY - startY;
        let newLeft = origLeft + dx;
        let newTop = origTop + dy;
        const win = window;
        const minLeft = 0, minTop = 0;
        const maxLeft = win.innerWidth - chatbotWindow.offsetWidth;
        const maxTop = win.innerHeight - chatbotWindow.offsetHeight;
        newLeft = Math.max(minLeft, Math.min(maxLeft, newLeft));
        newTop = Math.max(minTop, Math.min(maxTop, newTop));
        chatbotWindow.style.left = newLeft + 'px';
        chatbotWindow.style.top = newTop + 'px';
        chatbotWindow.style.right = 'auto';
        chatbotWindow.style.bottom = 'auto';
        chatbotWindow.style.position = 'fixed';
      });
      document.addEventListener('mouseup', function(e) {
        if (isDragging) {
          isDragging = false;
          chatbotWindow.style.transition = '';
          document.body.style.userSelect = '';
        }
      });
      chatbotHeader.addEventListener('touchstart', function(e) {
        if (e.touches.length !== 1) return;
        isDragging = true;
        chatbotWindow.style.transition = 'none';
        const rect = chatbotWindow.getBoundingClientRect();
        origLeft = rect.left;
        origTop = rect.top;
        startX = e.touches[0].clientX;
        startY = e.touches[0].clientY;
        document.body.style.userSelect = 'none';
      }, {passive: false});
      document.addEventListener('touchmove', function(e) {
        if (!isDragging || e.touches.length !== 1) return;
        let dx = e.touches[0].clientX - startX;
        let dy = e.touches[0].clientY - startY;
        let newLeft = origLeft + dx;
        let newTop = origTop + dy;
        const win = window;
        const minLeft = 0, minTop = 0;
        const maxLeft = win.innerWidth - chatbotWindow.offsetWidth;
        const maxTop = win.innerHeight - chatbotWindow.offsetHeight;
        newLeft = Math.max(minLeft, Math.min(maxLeft, newLeft));
        newTop = Math.max(minTop, Math.min(maxTop, newTop));
        chatbotWindow.style.left = newLeft + 'px';
        chatbotWindow.style.top = newTop + 'px';
        chatbotWindow.style.right = 'auto';
        chatbotWindow.style.bottom = 'auto';
        chatbotWindow.style.position = 'fixed';
        e.preventDefault();
      }, {passive: false});
      document.addEventListener('touchend', function(e) {
        if (isDragging) {
          isDragging = false;
          chatbotWindow.style.transition = '';
          document.body.style.userSelect = '';
        }
      });
    })();

    // Microphone/Voice Command Integration
    let recognition, recognizing = false;
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      recognition = new SpeechRecognition();
      recognition.lang = "en-US";
      recognition.interimResults = false;
      recognition.continuous = false;

      micBtn.onclick = function () {
        if (recognizing) {
          recognition.stop();
          return;
        }
        recognition.start();
      };

      recognition.onstart = function () {
        recognizing = true;
        micBtn.classList.add('recording');
        micBtn.setAttribute('title', 'Listening...');
      };
      recognition.onend = function () {
        recognizing = false;
        micBtn.classList.remove('recording');
        micBtn.setAttribute('title', 'Voice input');
      };
      recognition.onerror = function (e) {
        recognizing = false;
        micBtn.classList.remove('recording');
        micBtn.setAttribute('title', 'Voice input');
        if (e.error !== "no-speech") {
          alert("Microphone error: " + e.error);
        }
      };
      recognition.onresult = function (event) {
        if (!event.results || !event.results[0] || !event.results[0][0]) return;
        const transcript = event.results[0][0].transcript;
        if (transcript && transcript.trim().length > 0) {
          input.value = transcript.trim();
          setTimeout(() => {
            form.dispatchEvent(new Event('submit'));
          }, 100);
        }
      };
    } else {
      micBtn.style.display = "none";
    }
  </script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</body>
</html>