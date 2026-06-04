<?php
// ============================================================
// PathFinder – Shared Header (sidebar + topbar)
// File: includes/header.php
// Expected vars before include: $pageTitle (string), $depth (string)
// ============================================================
$pageTitle = $pageTitle ?? 'PathFinder';
$depth     = $depth     ?? '../';

$user       = isLoggedIn() ? currentUser() : null;
$notifCount = $user ? getUnreadCount((int)$user['id']) : 0;
$initials   = $user ? avatarInitials($user['name']) : '?';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | PathFinder</title>
  <link rel="stylesheet" href="<?= $depth ?>assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
  <script src="<?= $depth ?>assets/js/main.js" defer></script>
</head>
<body>
<div class="app-wrapper">

<!-- ── SIDEBAR ────────────────────────────────────────────── -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-box">🧭</div>
    <div>
      <div class="logo-name">PathFinder</div>
      <div class="logo-tag">AI Career Platform</div>
    </div>
  </div>

  <div class="sidebar-nav">
    <div class="nav-section">Overview</div>
    <a href="<?= $depth ?>user/dashboard.php" class="nav-item">
      <span class="nav-icon">🏠</span><span class="nav-label">Dashboard</span>
    </a>
    <a href="<?= $depth ?>user/profile.php" class="nav-item">
      <span class="nav-icon">👤</span><span class="nav-label">My Profile</span>
    </a>
    <a href="<?= $depth ?>user/skills.php" class="nav-item">
      <span class="nav-icon">⚡</span><span class="nav-label">My Skills</span>
    </a>

    <div class="nav-section">Assessment</div>
    <a href="<?= $depth ?>assessment/index.php" class="nav-item">
      <span class="nav-icon">📝</span><span class="nav-label">Take Test</span>
    </a>
    <a href="<?= $depth ?>assessment/result.php" class="nav-item">
      <span class="nav-icon">📊</span><span class="nav-label">My Results</span>
    </a>

    <div class="nav-section">Career</div>
    <a href="<?= $depth ?>career/recommendation.php" class="nav-item">
      <span class="nav-icon">🎯</span><span class="nav-label">Career Match</span>
    </a>
    <a href="<?= $depth ?>career/skill_gap.php" class="nav-item">
      <span class="nav-icon">📉</span><span class="nav-label">Skill Gap</span>
    </a>
    <a href="<?= $depth ?>career/roadmap.php" class="nav-item">
      <span class="nav-icon">🛤️</span><span class="nav-label">My Roadmap</span>
    </a>

    <div class="nav-section">Tools</div>
    <a href="<?= $depth ?>cv_builder/index.php" class="nav-item">
      <span class="nav-icon">📄</span><span class="nav-label">CV Builder</span>
    </a>
    <a href="<?= $depth ?>chatbot/index.php" class="nav-item">
      <span class="nav-icon">🤖</span><span class="nav-label">AI Chatbot</span>
    </a>

    <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
    <div class="nav-section">Administration</div>
    <a href="<?= $depth ?>admin/index.php" class="nav-item">
      <span class="nav-icon">🧑‍💼</span><span class="nav-label">Admin Panel</span>
    </a>
    <a href="<?= $depth ?>admin/users.php" class="nav-item">
      <span class="nav-icon">👥</span><span class="nav-label">Users</span>
    </a>
    <a href="<?= $depth ?>admin/questions.php" class="nav-item">
      <span class="nav-icon">❓</span><span class="nav-label">Questions</span>
    </a>
    <a href="<?= $depth ?>admin/results.php" class="nav-item">
      <span class="nav-icon">📋</span><span class="nav-label">All Results</span>
    </a>
    <?php endif; ?>
  </div>

  <div class="sidebar-bottom">
    <a href="<?= $depth ?>auth/logout.php" class="nav-item" style="margin:0 0 8px;color:var(--danger);">
      <span class="nav-icon">🚪</span><span class="nav-label">Logout</span>
    </a>
    <div class="user-mini">
      <div class="avatar"><?= $initials ?></div>
      <div style="flex:1;min-width:0;">
        <div class="fw-600" style="font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
          <?= htmlspecialchars($user['name'] ?? 'User') ?>
        </div>
        <div class="text-muted text-xs" style="text-transform:capitalize;">
          <?= htmlspecialchars($user['role'] ?? '') ?>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- ── MAIN AREA ──────────────────────────────────────────── -->
<div class="main-area">

  <!-- TOPBAR -->
  <header class="topbar">
    <button id="menuBtn" onclick="toggleSidebar()" class="icon-btn" style="display:none;" aria-label="Toggle menu">☰</button>
    <div class="topbar-title"><?= htmlspecialchars($pageTitle) ?></div>

    <div class="topbar-actions">
      <!-- Notifications -->
      <div class="notif-wrapper">
        <div class="icon-btn" onclick="toggleNotif()" role="button" aria-label="Notifications">
          🔔<?php if ($notifCount > 0): ?><span class="notif-badge"></span><?php endif; ?>
        </div>
        <div class="notif-dropdown" id="notifDropdown" role="dialog" aria-label="Notifications panel">
          <div class="notif-header">
            <span>🔔 Notifications <?php if ($notifCount): ?><span class="badge badge-danger"><?= $notifCount ?></span><?php endif; ?></span>
            <?php if ($notifCount): ?>
              <a href="<?= $depth ?>api/notif.php?action=mark_read" style="font-size:12px;color:var(--primary2);">Mark all read</a>
            <?php endif; ?>
          </div>
          <?php if ($user):
            $notifs = dbFetchAll(
              'SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 8',
              'i', $user['id']
            );
            if ($notifs):
              foreach ($notifs as $n): ?>
              <div class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>">
                <div class="notif-item-icon"><?= $n['icon'] ?></div>
                <div>
                  <div class="notif-item-text"><?= htmlspecialchars($n['message']) ?></div>
                  <div class="notif-item-time"><?= timeAgo($n['created_at']) ?></div>
                </div>
              </div>
              <?php endforeach;
            else: ?>
              <div class="notif-item"><div class="notif-item-text text-muted" style="padding:8px 0;">No notifications yet.</div></div>
            <?php endif;
          endif; ?>
        </div>
      </div>

      <!-- Theme toggle -->
      <button id="themeBtn" class="icon-btn" onclick="toggleTheme()" title="Toggle theme" aria-label="Toggle theme">☀️</button>

      <!-- Avatar -->
      <div class="avatar" title="<?= htmlspecialchars($user['name'] ?? '') ?>"><?= $initials ?></div>
    </div>
  </header>

  <!-- PAGE CONTENT (opened here, closed in footer.php) -->
  <div class="page-content">
