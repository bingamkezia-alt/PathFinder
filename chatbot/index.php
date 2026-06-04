<?php
// ============================================================
// PathFinder – AI Chatbot Page
// File: chatbot/index.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid  = (int)$_SESSION['user_id'];
$user = currentUser();
$init = avatarInitials($user['name']);

$pageTitle = 'AI Chatbot';
$depth     = '../';
include '../includes/header.php';
?>

<div style="display:grid;grid-template-columns:1fr 290px;gap:24px;align-items:start;">

  <!-- ── Chat Window ─────────────────────────────────────── -->
  <div class="card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;height:640px;">
    <!-- Header -->
    <div style="padding:18px 22px;background:linear-gradient(135deg,var(--primary),#8b7cf8);display:flex;align-items:center;gap:14px;flex-shrink:0;">
      <div style="width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;">🤖</div>
      <div style="flex:1;color:#fff;">
        <div style="font-weight:700;font-size:17px;">PathBot – AI Career Assistant</div>
        <div style="font-size:12px;opacity:.82;">Powered by PathFinder Intelligence Engine</div>
      </div>
      <div style="display:flex;align-items:center;gap:6px;color:rgba(255,255,255,.85);font-size:12px;">
        <span style="width:9px;height:9px;background:#4caf50;border-radius:50%;display:inline-block;animation:pulse 2s infinite;"></span> Online
      </div>
    </div>

    <!-- Messages area -->
    <div id="chatMessages" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:14px;background:var(--bg);">
      <!-- Welcome messages -->
      <div style="display:flex;gap:10px;align-items:flex-start;">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🤖</div>
        <div>
          <div class="chat-msg bot" style="border-radius:4px 14px 14px 14px;max-width:90%;">
            👋 Hi <strong><?= htmlspecialchars(explode(' ',$user['name'])[0]) ?></strong>! I'm <strong>PathBot</strong> — your personal AI career assistant. I can help you with career planning, skill recommendations, interview prep, salary insights, and more!
          </div>
          <div style="font-size:11px;color:var(--text3);margin-top:4px;padding-left:4px;"><?= date('g:i A') ?></div>
        </div>
      </div>
      <div style="display:flex;gap:10px;align-items:flex-start;">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🤖</div>
        <div class="chat-msg bot" style="border-radius:4px 14px 14px 14px;max-width:90%;">
          💡 Try asking me:<br>
          • <em>"What career is best for me?"</em><br>
          • <em>"Which skills should I learn in 2025?"</em><br>
          • <em>"How do I prepare for placement interviews?"</em><br>
          • <em>"What is the salary of a Data Scientist?"</em>
        </div>
      </div>
    </div>

    <!-- Quick suggestion chips -->
    <div style="padding:10px 16px;border-top:1px solid var(--border);background:var(--bg2);display:flex;gap:7px;overflow-x:auto;flex-shrink:0;scrollbar-width:none;">
      <?php
      $chips = ['Best career for MCA?','Top skills 2025','Interview tips','Data Scientist salary','Build portfolio','Python or JavaScript?','Freelancing tips','Remote jobs'];
      foreach ($chips as $chip):
      ?>
      <button onclick="sendQuick(this,'<?= addslashes($chip) ?>')"
              style="flex-shrink:0;padding:6px 14px;border-radius:20px;border:1px solid var(--border2);background:var(--glass);color:var(--text);font-size:12.5px;cursor:pointer;transition:var(--trans);white-space:nowrap;font-family:inherit;"
              onmouseover="this.style.background='var(--p-alpha)';this.style.borderColor='var(--primary)'"
              onmouseout="this.style.background='var(--glass)';this.style.borderColor='var(--border2)'">
        <?= $chip ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Input -->
    <div style="padding:14px 16px;border-top:1px solid var(--border);background:var(--bg2);display:flex;gap:10px;align-items:center;flex-shrink:0;">
      <input type="text" id="mainChatInput" placeholder="Ask PathBot anything about your career..."
             style="flex:1;padding:11px 16px;background:var(--bg3);border:1px solid var(--border);border-radius:24px;font-size:14px;color:var(--text);outline:none;font-family:inherit;transition:var(--trans);"
             onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'"
             onkeydown="if(event.key==='Enter')sendMainChat()">
      <button onclick="sendMainChat()"
              style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));border:none;cursor:pointer;font-size:18px;color:#fff;flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:var(--trans);"
              onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform=''">
        ➤
      </button>
    </div>
  </div>

  <!-- ── Right Panel ──────────────────────────────────────── -->
  <div style="display:flex;flex-direction:column;gap:16px;">

    <!-- Bot Profile -->
    <div class="card" style="text-align:center;padding:24px 16px;">
      <div style="font-size:48px;margin-bottom:10px;">🤖</div>
      <div style="font-size:17px;font-weight:700;">PathBot</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px;margin-bottom:12px;">AI Career Intelligence Assistant</div>
      <span class="badge badge-success" style="font-size:12px;">● Always Online</span>
      <div style="margin-top:14px;font-size:12px;color:var(--text3);">Trained on career data,<br>job market trends &amp; skills intelligence</div>
    </div>

    <!-- Topics -->
    <div class="card">
      <div class="section-title" style="margin-bottom:12px;font-size:15px;">🧠 Topics I Know</div>
      <?php
      $topics = [
        ['🎯','Career Guidance','Careers based on your profile'],
        ['⚡','Skill Advice','What to learn next'],
        ['💼','Interview Prep','Ace your placement drives'],
        ['💰','Salary Insights','Real market salary data'],
        ['🛤️','Learning Paths','Step-by-step roadmaps'],
        ['📄','Resume Tips','CV writing best practices'],
        ['🏢','Companies','Top tech companies to target'],
        ['📚','Free Resources','Best learning platforms'],
      ];
      foreach ($topics as [$ic,$title,$desc]):
      ?>
      <div onclick="sendQuick(null,'Tell me about <?= addslashes($title) ?>')"
           style="display:flex;gap:10px;padding:9px 8px;border-bottom:1px solid var(--border);cursor:pointer;border-radius:6px;transition:var(--trans);"
           onmouseover="this.style.background='var(--glass2)'" onmouseout="this.style.background=''">
        <span style="font-size:16px;flex-shrink:0;"><?= $ic ?></span>
        <div>
          <div style="font-size:13px;font-weight:600;"><?= $title ?></div>
          <div style="font-size:11px;color:var(--text2);"><?= $desc ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Quick Links -->
    <div class="card">
      <div class="section-title" style="font-size:15px;margin-bottom:12px;">⚡ Quick Actions</div>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <a href="../career/recommendation.php" class="btn btn-primary btn-full btn-sm">🎯 Career Match</a>
        <a href="../career/skill_gap.php"       class="btn btn-outline btn-full btn-sm">📉 Skill Gap</a>
        <a href="../assessment/index.php"        class="btn btn-outline btn-full btn-sm">📝 Take Test</a>
        <a href="../cv_builder/index.php"        class="btn btn-outline btn-full btn-sm">📄 Build CV</a>
        <a href="../career/roadmap.php"          class="btn btn-outline btn-full btn-sm">🛤️ Roadmap</a>
      </div>
    </div>
  </div>
</div>

<style>
@media(max-width:800px){
  div[style*="grid-template-columns:1fr 290px"]{grid-template-columns:1fr !important;}
}
</style>

<script>
// ── Extended knowledge base ──────────────────────────────────
const KB = {
  'career':       '🎯 Top careers for MCA graduates:\n• **Software Engineer** — ₹8–20 LPA · Builds apps & systems\n• **Data Scientist** — ₹10–25 LPA · ML, AI & analytics\n• **Full Stack Dev** — ₹7–18 LPA · Frontend + backend\n• **UI/UX Designer** — ₹6–15 LPA · User experience design\n• **ML Engineer** — ₹12–28 LPA · AI model development\n\nTake our assessment for YOUR personalised career match!',
  'skill':        '⚡ Most in-demand skills in 2025:\n• **Web:** React, TypeScript, Node.js, PHP\n• **Data:** Python, TensorFlow, SQL, Pandas\n• **Cloud:** AWS, Docker, Kubernetes, CI/CD\n• **Design:** Figma, Adobe XD, Prototyping\n• **Soft:** Communication, Problem Solving, Leadership\n\nAdd them in your Skills section!',
  'salary':       '💰 Average salaries in India (2025):\n• Software Engineer — ₹8–20 LPA\n• Data Scientist — ₹10–25 LPA\n• ML Engineer — ₹12–28 LPA\n• Full Stack Dev — ₹7–18 LPA\n• UI/UX Designer — ₹6–15 LPA\n• Product Manager — ₹10–22 LPA',
  'interview':    '💼 Placement interview preparation:\n1. Practice DSA daily on **LeetCode** (Easy → Medium)\n2. Revise core subjects: DBMS, OS, CN, OOP\n3. Prepare **3 project walkthroughs** with tech details\n4. Study system design basics (Load Balancers, DBs)\n5. Mock interviews on **Pramp** or **Interviewing.io**\n6. Research the company\'s products and tech stack',
  'python':       '🐍 Python learning path:\nBasics → OOP → NumPy/Pandas → Matplotlib → Scikit-learn → TensorFlow/PyTorch\n\nBest resources: Kaggle Learn, Real Python, CS50P (free).\nPractice: Kaggle competitions, HackerRank Python challenges.',
  'javascript':   '🌐 JavaScript path:\nBasics → ES6+ → DOM → Fetch API → React.js → Node.js → TypeScript\n\nOnly language that runs in browsers AND on servers! Very high demand.',
  'mca':          '🎓 MCA is excellent! It opens doors to:\n• Software Development\n• Data Science & AI\n• Cloud Computing\n• IT Management\n• Full Stack Development\n\nFocus on: practical projects, open-source contributions, and a strong GitHub portfolio.',
  'portfolio':    '🏗️ Build a strong portfolio:\n• Create **3–4 end-to-end projects** (not just tutorials)\n• Host everything on **GitHub** with good READMEs\n• Deploy live demos on Vercel/Netlify/Heroku\n• Write technical blogs on Dev.to or Medium\n• Contribute to open-source projects',
  'roadmap':      '🛤️ Your personalised roadmap is in the **Career section**! It shows phase-by-phase plans with resources tailored to your career match.',
  'resume':       '📄 Resume tips for freshers:\n• Keep it **1 page**\n• Use action verbs ("Built", "Designed", "Deployed")\n• Quantify achievements where possible\n• Include your GitHub link\n• List 3–5 strong projects with tech stack\n• Tailor keywords for each job description\n\nOr just use our **CV Builder** for an instant professional CV!',
  'internship':   '🏢 Find internships on:\n• **Internshala** — India\'s largest internship portal\n• **LinkedIn** — Professional network + job listings\n• **AngelList/Wellfound** — Startup internships\n• **HackerEarth** — Tech competitions + hiring\n• **GitHub Student Pack** — Free tools + opportunities\n• Company career pages (direct applications work!)',
  'freelancing':  '💻 Start freelancing as a developer:\n1. Build 2–3 solid portfolio projects\n2. Create profiles on **Upwork**, **Fiverr**, **Toptal**\n3. Start with small projects to build reviews\n4. Specialise in a niche (React apps, WordPress, APIs)\n5. Network on LinkedIn and Twitter/X',
  'remote':       '🌐 Find remote jobs:\n• **Remote.co**, **We Work Remotely**, **Remote OK**\n• **LinkedIn** (filter: Remote)\n• **AngelList** for startup remote roles\n• **Toptal** for senior freelance remote work\n• Build strong GitHub + LinkedIn profile first!',
  'company':      '🏢 Top tech companies hiring MCA freshers in India:\n• **Service:** TCS, Infosys, Wipro, HCL, Cognizant, Accenture\n• **Product:** Microsoft, Google, Amazon, Flipkart, Swiggy\n• **Startups:** BYJU\'S, Razorpay, Zomato, Freshworks, Zoho\n• **Finance:** JP Morgan, Goldman Sachs (tech roles)',
  'resource':     '📚 Best free learning resources:\n• **freeCodeCamp** — Web dev full curriculum\n• **Kaggle Learn** — Data science & ML\n• **CS50 Harvard** — Computer science fundamentals\n• **The Odin Project** — Full stack web dev\n• **MIT OpenCourseWare** — University-level courses\n• **YouTube** — Traversy Media, Fireship, Corey Schafer',
  'hello':        '👋 Hello! Great to have you here. What would you like to explore today — careers, skills, interview prep, or something else?',
  'hi':           '😊 Hi there! I\'m PathBot. How can I help you on your career journey today?',
  'thanks':       '🙏 You\'re most welcome! Don\'t hesitate to ask anything else. Best of luck on your career journey! 🚀',
  'default':      '🤖 That\'s a great question! I can help with **career guidance**, **skill recommendations**, **salary insights**, **interview preparation**, **learning roadmaps**, or **job search tips**. What would you like to know more about?',
};

function getReply(msg) {
  const lower = msg.toLowerCase();
  for (const [key, reply] of Object.entries(KB)) {
    if (key !== 'default' && lower.includes(key)) return reply;
  }
  return KB['default'];
}

const userInitials = '<?= $init ?>';

function appendMsg(text, type) {
  const box = document.getElementById('chatMessages');
  const isBot = type === 'bot';
  const wrap  = document.createElement('div');
  wrap.style.cssText = `display:flex;gap:10px;align-items:flex-start;${isBot?'':'flex-direction:row-reverse;'}`;

  // Avatar
  const av  = document.createElement('div');
  av.style.cssText = 'width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;';
  if (isBot) { av.style.background='linear-gradient(135deg,var(--primary),var(--accent))'; av.textContent='🤖'; }
  else { av.style.cssText += 'background:linear-gradient(135deg,var(--accent),#00f5c8);font-size:13px;font-weight:700;color:#0a1f1a;'; av.textContent=userInitials; }

  // Message bubble
  const msg = document.createElement('div');
  msg.className = `chat-msg ${type}`;
  msg.style.cssText = isBot ? 'border-radius:4px 14px 14px 14px;max-width:82%;' : 'border-radius:14px 4px 14px 14px;max-width:82%;';
  msg.innerHTML = text.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>').replace(/\n/g,'<br>');

  // Time
  const time = document.createElement('div');
  time.style.cssText = 'font-size:11px;color:var(--text3);margin-top:4px;padding:0 4px;';
  time.textContent = new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});

  const inner = document.createElement('div');
  inner.appendChild(msg);
  inner.appendChild(time);
  wrap.appendChild(av);
  wrap.appendChild(inner);
  box.appendChild(wrap);
  box.scrollTop = box.scrollHeight;
}

function showTyping() {
  const box = document.getElementById('chatMessages');
  const el  = document.createElement('div');
  el.id = 'typingIndicator';
  el.style.cssText = 'display:flex;gap:10px;align-items:center;';
  el.innerHTML = `<div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🤖</div>
    <div class="chat-msg bot" style="border-radius:4px 14px 14px 14px;letter-spacing:4px;font-size:18px;">···</div>`;
  box.appendChild(el);
  box.scrollTop = box.scrollHeight;
}

function sendMainChat() {
  const input = document.getElementById('mainChatInput');
  const text  = input.value.trim();
  if (!text) return;
  input.value = '';
  appendMsg(text, 'user');
  showTyping();
  setTimeout(() => {
    document.getElementById('typingIndicator')?.remove();
    appendMsg(getReply(text), 'bot');
  }, 700 + Math.random() * 500);
}

function sendQuick(btn, text) {
  if (btn) { btn.style.opacity='.4'; btn.disabled=true; }
  document.getElementById('mainChatInput').value = text;
  sendMainChat();
}
</script>

<?php include '../includes/footer.php'; ?>
