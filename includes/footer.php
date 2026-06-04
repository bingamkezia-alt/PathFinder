<?php
// ============================================================
// PathFinder – Shared Footer
// File: includes/footer.php
// ============================================================
?>
  </div><!-- /page-content -->
</div><!-- /main-area -->
</div><!-- /app-wrapper -->

<!-- ── Floating Chatbot ──────────────────────────────────────── -->
<div class="chatbot-window hidden" id="chatbotWindow" role="dialog" aria-label="PathBot chat window">
  <div class="chatbot-head">
    <div style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">🤖</div>
    <div style="flex:1;">
      <div style="font-weight:700;font-size:15px;">PathBot</div>
      <div style="font-size:11px;opacity:.82;">AI Career Assistant &nbsp;●&nbsp; Online</div>
    </div>
    <button onclick="toggleChatbot()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;opacity:.8;line-height:1;" aria-label="Close chatbot">✕</button>
  </div>

  <div class="chatbot-messages" id="chatMessages" role="log" aria-live="polite">
    <div class="chat-msg bot">👋 Hi! I'm <strong>PathBot</strong>, your AI career assistant.<br>Ask me about careers, skills, salaries, or interview tips!</div>
    <div class="chat-msg bot">💡 Try: <em>"What career suits me?"</em> or <em>"Top skills in 2025?"</em></div>
  </div>

  <div class="chatbot-input">
    <input type="text" id="chatInput" placeholder="Ask anything about your career..." autocomplete="off" aria-label="Chat message input">
    <button onclick="sendChatMessage()" aria-label="Send message">➤</button>
  </div>
</div>

<button class="chatbot-fab" onclick="toggleChatbot()" title="Chat with PathBot" aria-label="Open PathBot chat">🤖</button>

<!-- Mobile sidebar overlay close -->
<script>
document.addEventListener('click', function (e) {
  const sidebar = document.getElementById('sidebar');
  const menuBtn = document.getElementById('menuBtn');
  if (sidebar && sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn) {
    sidebar.classList.remove('open');
  }
});
</script>
</body>
</html>
