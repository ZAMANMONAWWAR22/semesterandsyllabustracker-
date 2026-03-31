<?php
// ============================================================
//  index.php  —  Landing Page
// ============================================================
require_once __DIR__ . '/auth.php';
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="hi" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semester & Syllabus Tracker</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .hero-visual {
      margin-top: 60px;
      display: flex; justify-content: center;
    }
    .mock-card {
      width: min(560px, 90vw);
      padding: 24px;
    }
    .mock-subject-row {
      display: flex; align-items: center; gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--glass-border);
    }
    .mock-subject-row:last-child { border-bottom: none; }
    .mock-icon {
      width: 36px; height: 36px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem; flex-shrink: 0;
    }
    .mock-bar-wrap { flex: 1; }
    .mock-bar-label { font-size: 0.82rem; font-weight: 600; margin-bottom: 6px; font-family: 'Outfit', sans-serif; }
    .mock-pct { font-size: 0.78rem; color: var(--accent); font-weight: 700; }
    footer {
      text-align: center;
      padding: 28px;
      color: var(--text-muted);
      font-size: 0.85rem;
      border-top: 1px solid var(--glass-border);
    }
  </style>
</head>
<body>
<div class="aurora-3"></div>

<!-- Navbar -->
<nav class="landing-nav glass-sm">
  <div class="nav-brand">
    <div class="brand-icon">📚</div>
    CampusSync
  </div>
  <div class="nav-actions">
    <span class="theme-icon">☀️</span>
    <div class="theme-toggle" id="themeToggle" title="Dark/Light Mode"></div>
    <span class="theme-icon">🌙</span>
    <a href="login.php" class="btn btn-outline btn-sm">Login</a>
    <a href="login.php?tab=signup" class="btn btn-primary btn-sm">Sign Up</a>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner animate-in">
    <div class="hero-eyebrow">✨ Academic Excellence Platform</div>
    <h1 class="hero-title">Track Your Syllabus,<br>Ace Every Semester</h1>
    <p class="hero-sub">
      Students ke liye progress tracking, professors ke liye seamless syllabus management —
      sab kuch ek hi jagah. Glassmorphism design ke saath beautiful experience.
    </p>
    <div class="hero-cta">
      <a href="login.php?tab=signup" class="btn btn-primary btn-lg">🚀 Abhi Start Karein</a>
      <a href="login.php" class="btn btn-outline btn-lg">👤 Login Karein</a>
    </div>

    <!-- Mini Dashboard Preview -->
    <div class="hero-visual">
      <div class="mock-card glass animate-in" style="animation-delay:0.2s">
        <div style="font-family:'Outfit',sans-serif; font-weight:700; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center;">
          <span>📊 Semester 4 Progress</span>
          <span class="badge badge-success">3rd Year</span>
        </div>
        <div class="mock-subject-row">
          <div class="mock-icon" style="background:rgba(108,63,255,.15);">💻</div>
          <div class="mock-bar-wrap">
            <div class="mock-bar-label">Data Structures &amp; Algorithms</div>
            <div class="progress-wrap"><div class="progress-fill" style="width:78%"></div></div>
          </div>
          <div class="mock-pct">78%</div>
        </div>
        <div class="mock-subject-row">
          <div class="mock-icon" style="background:rgba(0,188,212,.15);">🧮</div>
          <div class="mock-bar-wrap">
            <div class="mock-bar-label">Operating Systems</div>
            <div class="progress-wrap"><div class="progress-fill" style="width:55%"></div></div>
          </div>
          <div class="mock-pct">55%</div>
        </div>
        <div class="mock-subject-row">
          <div class="mock-icon" style="background:rgba(255,75,139,.15);">🌐</div>
          <div class="mock-bar-wrap">
            <div class="mock-bar-label">Computer Networks</div>
            <div class="progress-wrap"><div class="progress-fill" style="width:92%"></div></div>
          </div>
          <div class="mock-pct">92%</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="features">
  <div class="section-heading">
    <h2>Har Role Ke Liye Designed</h2>
    <p>Students aur Professors dono ke liye powerful tools</p>
  </div>
  <div class="features-grid">
    <div class="feature-card glass animate-in">
      <span class="feature-icon">📈</span>
      <div class="feature-title">Progress Tracking</div>
      <p class="text-muted">Topic-wise progress bars se apni readiness ek nazar mein dekho</p>
    </div>
    <div class="feature-card glass animate-in" style="animation-delay:.1s">
      <span class="feature-icon">🎓</span>
      <div class="feature-title">Professor Dashboard</div>
      <p class="text-muted">Subjects, units, topics aur announcements easily manage karo</p>
    </div>
    <div class="feature-card glass animate-in" style="animation-delay:.2s">
      <span class="feature-icon">🌗</span>
      <div class="feature-title">Dark &amp; Light Mode</div>
      <p class="text-muted">Apni aankhon ke hisaab se theme choose karo, preference save hoti hai</p>
    </div>
    <div class="feature-card glass animate-in" style="animation-delay:.3s">
      <span class="feature-icon">📱</span>
      <div class="feature-title">Fully Responsive</div>
      <p class="text-muted">Mobile, tablet ya desktop — har device pe perfectly kaam karta hai</p>
    </div>
    <div class="feature-card glass animate-in" style="animation-delay:.4s">
      <span class="feature-icon">📢</span>
      <div class="feature-title">Announcements</div>
      <p class="text-muted">Professors important updates instantly students tak pahuncha sakte hain</p>
    </div>
    <div class="feature-card glass animate-in" style="animation-delay:.5s">
      <span class="feature-icon">🔒</span>
      <div class="feature-title">Role-based Access</div>
      <p class="text-muted">Student aur Professor ke alag dashboards aur alag permissions</p>
    </div>
  </div>
</section>

<footer>
  <p>© 2025 SyllaTrack &mdash; Semester &amp; Syllabus Tracker &nbsp;|&nbsp; Built with 💜 for students</p>
</footer>

<script>
  // Theme Toggle
  const saved = localStorage.getItem('sst-theme') || 'light';
  document.documentElement.setAttribute('data-theme', saved);
  document.getElementById('themeToggle').addEventListener('click', () => {
    const cur = document.documentElement.getAttribute('data-theme');
    const next = cur === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('sst-theme', next);
  });
</script>
</body>
</html>
