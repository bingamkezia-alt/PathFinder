// ============================================================
// PathFinder – Master JavaScript  |  assets/js/main.js
// ============================================================

/* ── Theme ──────────────────────────────────────────────────── */
(function () {
  const saved = localStorage.getItem('pf_theme') || 'dark';
  if (saved === 'light') document.body.classList.add('light-mode');
})();

function toggleTheme() {
  document.body.classList.toggle('light-mode');
  const theme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
  localStorage.setItem('pf_theme', theme);
  const btn = document.getElementById('themeBtn');
  if (btn) btn.textContent = theme === 'light' ? '🌙' : '☀️';
}

/* ── Sidebar mobile toggle ──────────────────────────────────── */
function toggleSidebar() {
  document.querySelector('.sidebar')?.classList.toggle('open');
}

/* ── Notifications dropdown ─────────────────────────────────── */
function toggleNotif() {
  const dd = document.getElementById('notifDropdown');
  if (dd) dd.classList.toggle('open');
}
document.addEventListener('click', function (e) {
  const w = document.querySelector('.notif-wrapper');
  if (w && !w.contains(e.target)) {
    document.getElementById('notifDropdown')?.classList.remove('open');
  }
});

/* ── OTP input boxes ────────────────────────────────────────── */
function initOTPBoxes() {
  const boxes = document.querySelectorAll('.otp-box');
  if (!boxes.length) return;
  boxes.forEach((box, i) => {
    box.addEventListener('input', function () {
      this.value = this.value.replace(/\D/g, '').slice(-1);
      if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
      assembleOTP();
    });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'Backspace' && !this.value && i > 0) boxes[i - 1].focus();
    });
    box.addEventListener('paste', function (e) {
      e.preventDefault();
      const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
      [...text].forEach((ch, j) => { if (boxes[j]) boxes[j].value = ch; });
      assembleOTP();
      const next = Math.min(text.length, boxes.length - 1);
      boxes[next].focus();
    });
  });
}

function assembleOTP() {
  const boxes  = document.querySelectorAll('.otp-box');
  const hidden = document.getElementById('otp_hidden');
  if (hidden) hidden.value = [...boxes].map(b => b.value).join('');
}

/* ── Progress-bar animation ─────────────────────────────────── */
function animateProgressBars() {
  document.querySelectorAll('.progress-bar[data-width]').forEach(bar => {
    const w = parseFloat(bar.getAttribute('data-width')) || 0;
    requestAnimationFrame(() => { setTimeout(() => { bar.style.width = w + '%'; }, 120); });
  });
}

/* ── Assessment timer ───────────────────────────────────────── */
let _timerInterval = null;

function startTimer(totalSeconds, onExpire) {
  let remaining = totalSeconds;
  const display = document.getElementById('timerDisplay');
  const fill    = document.getElementById('timerFill');

  const tick = () => {
    const m = String(Math.floor(remaining / 60)).padStart(2, '0');
    const s = String(remaining % 60).padStart(2, '0');
    if (display) {
      display.textContent = `${m}:${s}`;
      display.classList.toggle('urgent', remaining <= 30);
    }
    if (fill) {
      fill.style.width = ((remaining / totalSeconds) * 100) + '%';
      fill.classList.toggle('urgent', remaining <= 30);
    }
    if (remaining <= 0) {
      clearInterval(_timerInterval);
      if (typeof onExpire === 'function') onExpire();
      return;
    }
    remaining--;
  };
  tick();
  _timerInterval = setInterval(tick, 1000);
}

/* ── Answer selection ───────────────────────────────────────── */
function selectOption(el, questionId, answer) {
  // Deselect all options for this question
  document.querySelectorAll(`[data-q="${questionId}"] .option`).forEach(opt => {
    opt.classList.remove('selected');
    const letter = opt.querySelector('.opt-letter');
    if (letter) { letter.style.background = ''; letter.style.borderColor = ''; letter.style.color = ''; }
  });
  el.classList.add('selected');
  const hidden = document.getElementById('ans_' + questionId);
  if (hidden) hidden.value = answer;
}

/* ── Tab switching ──────────────────────────────────────────── */
function switchTab(panelId, groupClass, btn) {
  document.querySelectorAll('.' + groupClass).forEach(p => (p.style.display = 'none'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  const panel = document.getElementById(panelId);
  if (panel) panel.style.display = 'block';
  if (btn) btn.classList.add('active');
}

/* ── Toast notifications ────────────────────────────────────── */
function showToast(msg, type = 'info') {
  const colors = { info: 'var(--primary)', success: 'var(--success)', error: 'var(--danger)', warn: 'var(--warn)' };
  const el = document.createElement('div');
  el.style.cssText = `
    position:fixed;bottom:100px;right:28px;z-index:800;
    background:var(--bg2);border:1px solid ${colors[type] || colors.info};
    color:var(--text);padding:13px 20px;border-radius:12px;
    font-size:14px;box-shadow:var(--shadow);
    animation:fadeIn .3s ease;max-width:300px;line-height:1.4;
  `;
  el.textContent = msg;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3500);
}

/* ── Confirm helper ─────────────────────────────────────────── */
function confirmAction(msg, url) {
  if (confirm(msg || 'Are you sure?')) window.location.href = url;
}

/* ── Chart.js global defaults ───────────────────────────────── */
function applyChartDefaults() {
  if (typeof Chart === 'undefined') return;
  Chart.defaults.color       = '#8892a4';
  Chart.defaults.borderColor = 'rgba(255,255,255,0.07)';
  Chart.defaults.font.family = "-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif";
  Chart.defaults.font.size   = 13;
  Chart.defaults.plugins.legend.labels.usePointStyle = true;
}

/* ── Chatbot (floating widget) ──────────────────────────────── */
const _botReplies = {
  'hello':        '👋 Hello! I\'m PathBot, your AI career assistant. Ask me anything about careers, skills, or your learning path!',
  'hi':           '😊 Hi there! How can I help you with your career journey today?',
  'career':       '🎯 Top careers for MCA students: **Software Engineer** (₹8–20L), **Data Scientist** (₹10–25L), **Full Stack Developer** (₹7–18L), **UI/UX Designer** (₹6–15L). Take our assessment for your personal match!',
  'skill':        '⚡ Most in-demand skills (2025): Python, JavaScript, React, SQL, Machine Learning, Cloud (AWS/Azure), Docker, TypeScript. Add them to your profile!',
  'salary':       '💰 Average salaries in India — Software Engineer: ₹8–20L | Data Scientist: ₹10–25L | ML Engineer: ₹12–28L | Full Stack Dev: ₹7–18L.',
  'python':       '🐍 Python is #1 for Data Science & AI. Path: Basics → NumPy/Pandas → Matplotlib → Scikit-learn → TensorFlow. Use Kaggle for practice!',
  'interview':    '💼 Interview tips: Practice DSA daily on LeetCode, revise DBMS/OS/CN, prepare 3 project walkthroughs, do mock interviews on Pramp!',
  'roadmap':      '🛤️ Your personalised roadmap is in the Career section. It shows step-by-step phases with resources tailored to your career match!',
  'resume':       '📄 Resume tips: 1 page for freshers, quantify achievements, include GitHub link, list 3–5 strong projects. Use our CV Builder for an instant polished CV!',
  'internship':   '🏢 Find internships on: Internshala, LinkedIn, AngelList, HackerEarth, company career pages, GitHub Student Pack.',
  'mca':          '🎓 MCA opens doors to: Software Development, Data Science, Cloud Computing, IT Management. Focus on practical projects and open-source contributions!',
  'assessment':   '📝 Head to the Assessment section to take MCQ tests in Web Dev, Data Science, Design, and Aptitude — with instant scoring and career match!',
  'cv':           '📄 Visit the CV Builder to auto-generate a professional PDF resume from your profile, skills, and test scores!',
  'thanks':       '🙏 You\'re most welcome! Feel free to ask anything else. I\'m always here to help!',
  'default':      '🤖 Great question! I can help with career guidance, skills, roadmaps, salaries, interview prep, or learning resources. What would you like to explore?',
};

function _getBotReply(msg) {
  const lower = msg.toLowerCase();
  for (const [key, reply] of Object.entries(_botReplies)) {
    if (key !== 'default' && lower.includes(key)) return reply;
  }
  return _botReplies.default;
}

function toggleChatbot() {
  document.getElementById('chatbotWindow')?.classList.toggle('hidden');
}

function sendChatMessage() {
  const input = document.getElementById('chatInput');
  if (!input || !input.value.trim()) return;
  const msg   = input.value.trim();
  input.value = '';
  _appendFloatMsg(msg, 'user');
  setTimeout(() => _appendFloatMsg(_getBotReply(msg), 'bot'), 700 + Math.random() * 400);
}

function _appendFloatMsg(text, type) {
  const box = document.getElementById('chatMessages');
  if (!box) return;
  const div      = document.createElement('div');
  div.className  = `chat-msg ${type}`;
  div.innerHTML  = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
  box.appendChild(div);
  box.scrollTop  = box.scrollHeight;
}

/* ── Active nav highlighting ────────────────────────────────── */
function _markActiveNav() {
  const path = window.location.pathname.replace(/\\/g, '/');
  document.querySelectorAll('.nav-item[href]').forEach(item => {
    const href = item.getAttribute('href').replace(/\.\.\//g, '/');
    const file = href.split('/').pop().replace('.php', '');
    if (file && path.includes(file)) item.classList.add('active');
  });
}

/* ── DOM ready ──────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  // Theme button label
  const themeBtn = document.getElementById('themeBtn');
  if (themeBtn) themeBtn.textContent = document.body.classList.contains('light-mode') ? '🌙' : '☀️';

  initOTPBoxes();
  animateProgressBars();
  applyChartDefaults();
  _markActiveNav();

  // Chatbot enter key
  const chatInput = document.getElementById('chatInput');
  if (chatInput) chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendChatMessage(); });

  // Mobile menu button visibility
  const menuBtn = document.getElementById('menuBtn');
  if (menuBtn && window.innerWidth <= 900) menuBtn.style.display = 'flex';
  window.addEventListener('resize', () => {
    if (menuBtn) menuBtn.style.display = window.innerWidth <= 900 ? 'flex' : 'none';
  });
});
