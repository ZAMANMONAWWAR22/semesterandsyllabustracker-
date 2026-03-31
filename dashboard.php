<?php
// ============================================================
//  dashboard.php  —  Student & Professor Dashboard
// ============================================================
require_once __DIR__ . '/auth.php';
requireLogin();

// Handle logout
if (isset($_GET['logout'])) { logoutUser(); }

$user = currentUser();
$isProfessor = ($user['role'] === 'professor');
$pageName    = $isProfessor ? 'Professor Dashboard' : 'Student Dashboard';
?>
<!DOCTYPE html>
<html lang="hi" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageName ?> — SyllaTrack</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Semester selector chips */
    .sem-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .sem-chip {
      padding: 6px 16px;
      border-radius: var(--radius-full);
      border: 1.5px solid var(--input-border);
      background: var(--input-bg);
      cursor: pointer;
      font-family: 'Outfit', sans-serif;
      font-weight: 600;
      font-size: 0.85rem;
      color: var(--text-muted);
      transition: var(--transition);
    }
    .sem-chip.active { background: var(--accent); border-color: var(--accent); color: white; }
    .sem-chip:hover:not(.active) { border-color: var(--accent); color: var(--accent); }

    /* Subject detail panel */
    .detail-panel {
      display: none;
      flex-direction: column;
      gap: 16px;
    }
    .detail-panel.open { display: flex; }

    /* Back button */
    .back-btn {
      display: flex; align-items: center; gap: 6px;
      background: none; border: none; cursor: pointer;
      font-family: 'Outfit', sans-serif; font-weight: 600;
      color: var(--text-muted); font-size: 0.9rem;
      transition: var(--transition); padding: 0;
    }
    .back-btn:hover { color: var(--accent); }

    /* Prof panel */
    .prof-section { display: none; }
    .prof-section.active { display: block; }

    /* Sidebar separator bottom */
    .sidebar-bottom {
      margin-top: auto;
      padding-top: 12px;
      border-top: 1px solid var(--sidebar-border);
    }

    /* Overlay for mobile sidebar */
    .sidebar-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.35);
      z-index: 40;
    }
    @media(max-width:900px) {
      .sidebar-overlay.open { display: block; }
    }
  </style>
</head>
<body>
<div class="aurora-3"></div>

<!-- ===================== NAVBAR ===================== -->
<header class="navbar">
  <div style="display:flex;align-items:center;gap:14px;">
    <button class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </button>
    <a href="index.php" class="nav-brand">
      <div class="brand-icon">📚</div>
      SyllaTrack
    </a>
  </div>
  <div class="nav-actions">
    <span style="font-size:.8rem;">☀️</span>
    <div class="theme-toggle" id="themeToggle"></div>
    <span style="font-size:.8rem;">🌙</span>
    <div class="nav-user-pill">
      <div class="nav-avatar"><?= strtoupper(substr($user['name'], 0, 2)) ?></div>
      <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>
      <span class="badge <?= $isProfessor ? 'badge-warning' : 'badge-accent' ?>" style="font-size:.7rem;">
        <?= $isProfessor ? '👨‍🏫 Prof' : '🎓 S'.($user['semester'] ?? '') ?>
      </span>
    </div>
    <a href="dashboard.php?logout=1" class="btn btn-ghost btn-sm">Logout</a>
  </div>
</header>

<!-- Mobile sidebar overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===================== LAYOUT ===================== -->
<div class="app-layout">

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar" id="sidebar">
    <?php if ($isProfessor): ?>
      <!-- Professor Nav -->
      <div class="sidebar-section-title">Management</div>
      <a class="sidebar-item active" href="#" data-section="subjects">
        <span class="s-icon">📋</span> Mere Subjects
      </a>
      <a class="sidebar-item" href="#" data-section="add-subject">
        <span class="s-icon">➕</span> Naya Subject
      </a>
      <a class="sidebar-item" href="#" data-section="topics">
        <span class="s-icon">📝</span> Topics Manage
      </a>
      <div class="sidebar-section-title">Communication</div>
      <a class="sidebar-item" href="#" data-section="announcements">
        <span class="s-icon">📢</span> Announcements
      </a>
      <a class="sidebar-item" href="#" data-section="add-announcement">
        <span class="s-icon">✉️</span> Naya Notice
      </a>

    <?php else: ?>
      <!-- Student Nav -->
      <div class="sidebar-section-title">My Learning</div>
      <a class="sidebar-item active" href="#" data-section="overview">
        <span class="s-icon">🏠</span> Overview
      </a>
      <a class="sidebar-item" href="#" data-section="subjects">
        <span class="s-icon">📖</span> Subjects
      </a>
      <a class="sidebar-item" href="#" data-section="announcements">
        <span class="s-icon">📢</span> Notices
      </a>
    <?php endif; ?>

    <div class="sidebar-bottom">
      <div class="sidebar-item" style="cursor:default;">
        <span class="s-icon">👤</span>
        <div>
          <div style="font-size:.82rem;font-weight:700;"><?= htmlspecialchars($user['name']) ?></div>
          <div class="text-muted" style="font-size:.74rem;"><?= ucfirst($user['role']) ?></div>
        </div>
      </div>
      <a href="dashboard.php?logout=1" class="sidebar-item" style="color:var(--danger);">
        <span class="s-icon">🚪</span> Logout
      </a>
    </div>
  </aside>

  <!-- ── MAIN CONTENT ── -->
  <main class="main-content" id="mainContent">

    <?php if ($isProfessor): ?>
    <!-- =========================================================
         PROFESSOR DASHBOARD
    ========================================================= -->

    <!-- Section: My Subjects -->
    <section class="prof-section active" id="sec-subjects">
      <div class="flex items-center gap-12" style="justify-content:space-between;flex-wrap:wrap;">
        <div>
          <h2>📋 Mere Subjects</h2>
          <p class="text-muted mt-4">Aapke dwara banaye gaye sabhi subjects</p>
        </div>
        <button class="btn btn-primary" onclick="switchSection('add-subject')">➕ Naya Subject</button>
      </div>

      <div id="profSubjectsList" class="subjects-grid mt-16">
        <div class="flex-center" style="padding:40px;"><div class="spinner"></div></div>
      </div>
    </section>

    <!-- Section: Add Subject -->
    <section class="prof-section" id="sec-add-subject">
      <h2>➕ Naya Subject Add Karein</h2>
      <p class="text-muted mt-4">Students ke liye naya subject create karein</p>

      <div class="glass" style="padding:28px;margin-top:20px;max-width:580px;">
        <form id="addSubjectForm" class="auth-form">
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Subject Name *</label>
              <input class="form-input" name="name" placeholder="e.g. Data Structures" required>
            </div>
            <div class="form-group">
              <label class="form-label">Subject Code *</label>
              <input class="form-input" name="code" placeholder="e.g. CS301" required>
            </div>
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Semester</label>
              <select class="form-select" name="semester">
                <?php for($i=1;$i<=8;$i++): ?>
                  <option value="<?=$i?>">Semester <?=$i?></option>
                <?php endfor; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Credits</label>
              <input class="form-input" name="credits" type="number" min="1" max="6" value="3">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-textarea" name="description" placeholder="Subject ke baare mein thoda batayein..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary">💾 Subject Save Karein</button>
        </form>
        <div id="addSubjectMsg" class="mt-8"></div>
      </div>
    </section>

    <!-- Section: Topics Management -->
    <section class="prof-section" id="sec-topics">
      <div class="flex items-center gap-12" style="justify-content:space-between;flex-wrap:wrap;">
        <div>
          <h2>📝 Topics Manage Karein</h2>
          <p class="text-muted mt-4">Kisi subject ke units aur topics add karein</p>
        </div>
      </div>

      <div class="glass" style="padding:24px;margin-top:20px;max-width:640px;">
        <div class="form-group">
          <label class="form-label">Subject Select Karein</label>
          <select class="form-select" id="topicSubjectSel">
            <option value="">— Select Subject —</option>
          </select>
        </div>
      </div>

      <div id="topicsList" class="glass" style="padding:24px;margin-top:16px;max-width:640px;display:none;">
        <div class="flex items-center gap-12" style="justify-content:space-between;margin-bottom:16px;">
          <h3>Topics</h3>
        </div>
        <div id="topicsListInner"></div>
        <div class="divider" style="margin:20px 0;"></div>
        <h4 style="margin-bottom:14px;font-family:'Outfit',sans-serif;">Naya Topic Add Karein</h4>
        <form id="addTopicForm">
          <div class="form-grid" style="margin-bottom:12px;">
            <div class="form-group">
              <label class="form-label">Unit No.</label>
              <input class="form-input" name="unit_no" type="number" min="1" max="10" value="1" required>
            </div>
            <div class="form-group">
              <label class="form-label">Unit Name</label>
              <input class="form-input" name="unit_name" placeholder="e.g. Arrays & Strings" required>
            </div>
          </div>
          <div class="form-group" style="margin-bottom:14px;">
            <label class="form-label">Topic</label>
            <input class="form-input" name="topic" placeholder="Topic ka naam likhein" required>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">➕ Topic Add Karein</button>
        </form>
        <div id="addTopicMsg" class="mt-8"></div>
      </div>
    </section>

    <!-- Section: Announcements List -->
    <section class="prof-section" id="sec-announcements">
      <div class="flex items-center gap-12" style="justify-content:space-between;flex-wrap:wrap;">
        <div>
          <h2>📢 Announcements</h2>
          <p class="text-muted mt-4">Aapke dwara diye gaye notices</p>
        </div>
        <button class="btn btn-primary" onclick="switchSection('add-announcement')">✉️ Naya Notice</button>
      </div>
      <div id="profAnnounceList" style="margin-top:20px;display:flex;flex-direction:column;gap:12px;">
        <div class="flex-center" style="padding:40px;"><div class="spinner"></div></div>
      </div>
    </section>

    <!-- Section: Add Announcement -->
    <section class="prof-section" id="sec-add-announcement">
      <h2>✉️ Naya Announcement</h2>
      <p class="text-muted mt-4">Students ke liye notice daalein</p>
      <div class="glass" style="padding:28px;margin-top:20px;max-width:580px;">
        <form id="addAnnounceForm" class="auth-form">
          <div class="form-group">
            <label class="form-label">Title *</label>
            <input class="form-input" name="title" placeholder="Announcement ka title" required>
          </div>
          <div class="form-group">
            <label class="form-label">Subject (Optional)</label>
            <select class="form-select" name="subject_id" id="annSubjectSel">
              <option value="">— Sab Students (Global) —</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea class="form-textarea" name="body" placeholder="Announcement ka poora message..." required style="min-height:120px;"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">📢 Post Karein</button>
        </form>
        <div id="addAnnounceMsg" class="mt-8"></div>
      </div>
    </section>

    <?php else: ?>
    <!-- =========================================================
         STUDENT DASHBOARD
    ========================================================= -->

    <!-- Section: Overview -->
    <section class="prof-section active" id="sec-overview">
      <div>
        <h2>👋 Namaste, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</h2>
        <p class="text-muted mt-4">Semester <?= $user['semester'] ?? '?' ?> ke saath aage badho 🚀</p>
      </div>

      <div class="stat-grid animate-in">
        <div class="stat-card glass">
          <div class="stat-icon purple">📚</div>
          <div class="stat-value" id="statSubjects">–</div>
          <div class="stat-label">Total Subjects</div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon cyan">📝</div>
          <div class="stat-value" id="statTopics">–</div>
          <div class="stat-label">Total Topics</div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon green">✅</div>
          <div class="stat-value" id="statDone">–</div>
          <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon pink">📊</div>
          <div class="stat-value" id="statPct">–</div>
          <div class="stat-label">Overall Progress</div>
        </div>
      </div>

      <!-- Quick subject progress overview -->
      <div class="glass" style="padding:24px;">
        <h3 style="margin-bottom:18px;">📈 Subject-wise Progress</h3>
        <div id="overviewSubjects">
          <div class="flex-center" style="padding:30px;"><div class="spinner"></div></div>
        </div>
      </div>

      <!-- Recent announcements -->
      <div class="glass" style="padding:24px;">
        <h3 style="margin-bottom:18px;">📢 Latest Notices</h3>
        <div id="overviewAnnounce">
          <div class="flex-center" style="padding:30px;"><div class="spinner"></div></div>
        </div>
      </div>
    </section>

    <!-- Section: Subjects List -->
    <section class="prof-section" id="sec-subjects">
      <div>
        <h2>📖 Mere Subjects</h2>
        <p class="text-muted mt-4">Semester <?= $user['semester'] ?> — Kisi subject pe click karein progress dekhne ke liye</p>
      </div>

      <!-- Subject Grid -->
      <div id="studentSubjectsGrid" class="subjects-grid">
        <div class="flex-center" style="padding:40px;grid-column:1/-1;"><div class="spinner"></div></div>
      </div>

      <!-- Topic Detail Panel -->
      <div class="detail-panel" id="topicDetailPanel">
        <div class="glass" style="padding:24px;">
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;flex-wrap:wrap;">
            <button class="back-btn" id="backToSubjects">← Wapas Subjects</button>
            <h3 id="detailSubjectName" style="flex:1;"></h3>
            <div id="detailProgress" class="badge badge-accent" style="font-size:.9rem;"></div>
          </div>
          <div class="progress-wrap" style="margin-bottom:20px;height:10px;">
            <div class="progress-fill" id="detailProgressBar" style="width:0%"></div>
          </div>
          <div id="detailTopics">
            <div class="flex-center" style="padding:30px;"><div class="spinner"></div></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Announcements -->
    <section class="prof-section" id="sec-announcements">
      <h2>📢 Notices &amp; Announcements</h2>
      <p class="text-muted mt-4">Professors ke important updates</p>
      <div id="studentAnnounceList" style="margin-top:20px;display:flex;flex-direction:column;gap:12px;">
        <div class="flex-center" style="padding:40px;"><div class="spinner"></div></div>
      </div>
    </section>

    <?php endif; ?>

  </main><!-- /main-content -->
</div><!-- /app-layout -->

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<script>
// ═══════════════════════════════════════════════════════
//   THEME
// ═══════════════════════════════════════════════════════
const saved = localStorage.getItem('sst-theme') || 'light';
document.documentElement.setAttribute('data-theme', saved);
document.getElementById('themeToggle').addEventListener('click', () => {
  const cur  = document.documentElement.getAttribute('data-theme');
  const next = cur === 'dark' ? 'light' : 'dark';
  document.documentElement.setAttribute('data-theme', next);
  localStorage.setItem('sst-theme', next);
});

// ═══════════════════════════════════════════════════════
//   MOBILE SIDEBAR
// ═══════════════════════════════════════════════════════
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');
const hamburger = document.getElementById('hamburger');

hamburger.addEventListener('click', () => {
  sidebar.classList.toggle('open');
  overlay.classList.toggle('open');
});
overlay.addEventListener('click', () => {
  sidebar.classList.remove('open');
  overlay.classList.remove('open');
});

// ═══════════════════════════════════════════════════════
//   TOAST HELPER
// ═══════════════════════════════════════════════════════
function toast(msg, type = 'info') {
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  el.innerHTML = `<span>${icons[type]}</span><span>${msg}</span>`;
  document.getElementById('toastContainer').appendChild(el);
  setTimeout(() => el.remove(), 3400);
}

// ═══════════════════════════════════════════════════════
//   SECTION SWITCHER
// ═══════════════════════════════════════════════════════
function switchSection(name) {
  document.querySelectorAll('.prof-section').forEach(s => s.classList.remove('active'));
  const el = document.getElementById('sec-' + name);
  if (el) el.classList.add('active');

  document.querySelectorAll('.sidebar-item').forEach(a => {
    a.classList.toggle('active', a.dataset.section === name);
  });

  // Close mobile sidebar
  sidebar.classList.remove('open');
  overlay.classList.remove('open');

  // Lazy-load section data
  sectionLoaders[name]?.();
}

document.querySelectorAll('.sidebar-item[data-section]').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    switchSection(a.dataset.section);
  });
});

// ═══════════════════════════════════════════════════════
//   AJAX HELPER
// ═══════════════════════════════════════════════════════
async function api(params, method = 'GET') {
  const url = 'handler.php';
  let res;
  if (method === 'GET') {
    const q = new URLSearchParams(params);
    res = await fetch(`${url}?${q}`);
  } else {
    const fd = new FormData();
    Object.entries(params).forEach(([k,v]) => fd.append(k,v));
    res = await fetch(url, { method: 'POST', body: fd });
  }
  return res.json();
}

// ═══════════════════════════════════════════════════════
//   RENDER HELPERS
// ═══════════════════════════════════════════════════════
function progressBadge(pct) {
  const cls = pct >= 80 ? 'badge-success' : pct >= 40 ? 'badge-warning' : 'badge-danger';
  return `<span class="badge ${cls}">${pct}%</span>`;
}

function renderAnnounces(list, container) {
  if (!list.length) {
    container.innerHTML = `<div class="empty-state"><span class="empty-icon">📭</span><p>Koi announcement nahi hai abhi.</p></div>`;
    return;
  }
  container.innerHTML = list.map(a => `
    <div class="announce-card glass-sm animate-in">
      <div class="announce-title">${escHtml(a.title)}</div>
      <div class="announce-meta">
        👨‍🏫 ${escHtml(a.professor_name)}
        ${a.subject_name ? `&nbsp;|&nbsp; 📖 ${escHtml(a.subject_name)}` : ''}
        &nbsp;|&nbsp; 🕒 ${formatDate(a.created_at)}
      </div>
      <div class="announce-body">${escHtml(a.body)}</div>
    </div>
  `).join('');
}

function escHtml(str) {
  const d = document.createElement('div');
  d.textContent = str || '';
  return d.innerHTML;
}

function formatDate(dt) {
  if (!dt) return '';
  return new Date(dt).toLocaleDateString('hi-IN', { day:'numeric', month:'short', year:'numeric' });
}

<?php if ($isProfessor): ?>
// ═══════════════════════════════════════════════════════
//   PROFESSOR LOGIC
// ═══════════════════════════════════════════════════════
let profSubjects = [];

async function loadProfSubjects() {
  const data = await api({ action: 'get_prof_subjects' });
  profSubjects = data.subjects || [];
  renderProfSubjects();
  populateSubjectDropdowns();
}

function renderProfSubjects() {
  const el = document.getElementById('profSubjectsList');
  if (!profSubjects.length) {
    el.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><span class="empty-icon">📋</span><p>Koi subject nahi banaya abhi. Naya subject add karein!</p></div>`;
    return;
  }
  el.innerHTML = profSubjects.map(s => `
    <div class="subject-card glass animate-in" onclick="loadProfTopics(${s.id}, '${escHtml(s.name)}')">
      <div class="subject-card-header">
        <div>
          <div class="subject-code">${escHtml(s.code)}</div>
          <div class="subject-name">${escHtml(s.name)}</div>
          <div class="subject-meta">Sem ${s.semester} &nbsp;|&nbsp; ${s.credits} Credits</div>
        </div>
        <span class="badge badge-info">${s.topic_count} Topics</span>
      </div>
      ${s.description ? `<p style="font-size:.85rem;color:var(--text-muted);">${escHtml(s.description)}</p>` : ''}
      <div style="display:flex;gap:8px;margin-top:4px;">
        <button class="btn btn-outline btn-sm" onclick="event.stopPropagation();selectTopicSubject(${s.id})">📝 Topics Edit</button>
      </div>
    </div>
  `).join('');
}

function populateSubjectDropdowns() {
  const sels = ['topicSubjectSel', 'annSubjectSel'];
  sels.forEach(id => {
    const sel = document.getElementById(id);
    if (!sel) return;
    const extra = id === 'annSubjectSel' ? '<option value="">— Sab Students (Global) —</option>' : '<option value="">— Select Subject —</option>';
    sel.innerHTML = extra + profSubjects.map(s =>
      `<option value="${s.id}">[Sem ${s.semester}] ${escHtml(s.name)} (${escHtml(s.code)})</option>`
    ).join('');
  });
}

function selectTopicSubject(id) {
  switchSection('topics');
  document.getElementById('topicSubjectSel').value = id;
  loadTopicsForSubject(id);
}

async function loadTopicsForSubject(subjectId) {
  if (!subjectId) { document.getElementById('topicsList').style.display='none'; return; }
  document.getElementById('topicsList').style.display = 'block';
  document.getElementById('topicsListInner').innerHTML = '<div class="spinner" style="margin:20px auto;"></div>';

  const data = await api({ action: 'get_prof_topics', subject_id: subjectId });
  const topics = data.topics || [];

  if (!topics.length) {
    document.getElementById('topicsListInner').innerHTML = `<div class="empty-state"><span class="empty-icon">📄</span><p>Is subject mein koi topic nahi hai. Neeche add karein.</p></div>`;
    return;
  }

  // Group by unit
  const units = {};
  topics.forEach(t => {
    const key = `${t.unit_no}||${t.unit_name}`;
    if (!units[key]) units[key] = [];
    units[key].push(t);
  });

  document.getElementById('topicsListInner').innerHTML = Object.entries(units).map(([key, ts]) => {
    const [unitNo, unitName] = key.split('||');
    return `
      <div class="unit-group" style="margin-bottom:16px;">
        <div class="unit-header">Unit ${unitNo}: ${escHtml(unitName)}</div>
        ${ts.map(t => `
          <div class="topic-item" id="topicItem${t.id}">
            <span style="flex:1;font-size:.9rem;">${escHtml(t.topic)}</span>
            <button class="btn btn-danger btn-sm btn-icon" onclick="deleteTopic(${t.id})" title="Delete">🗑</button>
          </div>
        `).join('')}
      </div>
    `;
  }).join('');
}

async function deleteTopic(id) {
  if (!confirm('Is topic ko delete karein?')) return;
  const data = await api({ action: 'delete_topic', topic_id: id }, 'POST');
  if (data.success) {
    document.getElementById('topicItem'+id)?.remove();
    toast('Topic delete ho gaya', 'success');
  } else {
    toast(data.error || 'Error', 'error');
  }
}

// Add Subject Form
document.getElementById('addSubjectForm').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.target);
  fd.append('action', 'add_subject');
  const res = await fetch('handler.php', { method: 'POST', body: fd });
  const data = await res.json();
  const msg = document.getElementById('addSubjectMsg');
  if (data.success) {
    toast('Subject add ho gaya! 🎉', 'success');
    e.target.reset();
    await loadProfSubjects();
    setTimeout(() => switchSection('subjects'), 600);
  } else {
    msg.innerHTML = `<div class="alert alert-danger">${escHtml(data.error)}</div>`;
  }
});

// Topic Subject Select change
document.getElementById('topicSubjectSel').addEventListener('change', function() {
  loadTopicsForSubject(this.value);
  if (this.value) document.getElementById('addTopicForm').dataset.subjectId = this.value;
});

// Add Topic Form
document.getElementById('addTopicForm').addEventListener('submit', async e => {
  e.preventDefault();
  const subjectId = document.getElementById('topicSubjectSel').value;
  if (!subjectId) { toast('Pehle subject select karein', 'error'); return; }
  const fd = new FormData(e.target);
  fd.append('action', 'add_topic');
  fd.append('subject_id', subjectId);
  const res = await fetch('handler.php', { method: 'POST', body: fd });
  const data = await res.json();
  if (data.success) {
    toast('Topic add ho gaya! ✅', 'success');
    e.target.reset();
    loadTopicsForSubject(subjectId);
  } else {
    document.getElementById('addTopicMsg').innerHTML = `<div class="alert alert-danger">${escHtml(data.error)}</div>`;
  }
});

// Add Announcement Form
document.getElementById('addAnnounceForm').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.target);
  fd.append('action', 'add_announcement');
  const res = await fetch('handler.php', { method: 'POST', body: fd });
  const data = await res.json();
  if (data.success) {
    toast('Announcement post ho gayi! 📢', 'success');
    e.target.reset();
    setTimeout(() => switchSection('announcements'), 600);
  } else {
    document.getElementById('addAnnounceMsg').innerHTML = `<div class="alert alert-danger">${escHtml(data.error)}</div>`;
  }
});

async function loadProfAnnouncements() {
  const container = document.getElementById('profAnnounceList');
  const data = await api({ action: 'get_announcements', semester: 1 });
  renderAnnounces(data.announcements || [], container);
}

const sectionLoaders = {
  'subjects':          loadProfSubjects,
  'add-subject':       () => {},
  'topics':            loadProfSubjects,
  'announcements':     loadProfAnnouncements,
  'add-announcement':  loadProfSubjects,
};

// Initial load
loadProfSubjects();

<?php else: ?>
// ═══════════════════════════════════════════════════════
//   STUDENT LOGIC
// ═══════════════════════════════════════════════════════
const MY_SEM = <?= (int)($user['semester'] ?? 1) ?>;
let allSubjects  = [];
let subjectTopics = {};   // cache: subjectId -> topics[]

async function loadStudentData() {
  const [subData, annData] = await Promise.all([
    api({ action: 'get_subjects', semester: MY_SEM }),
    api({ action: 'get_announcements', semester: MY_SEM })
  ]);
  allSubjects = subData.subjects || [];
  renderStudentSubjectsGrid();
  renderOverviewSubjects();
  renderAnnounces(annData.announcements || [], document.getElementById('overviewAnnounce'));
  renderAnnounces(annData.announcements || [], document.getElementById('studentAnnounceList'));
  updateStats();
}

function renderStudentSubjectsGrid() {
  const el = document.getElementById('studentSubjectsGrid');
  if (!allSubjects.length) {
    el.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><span class="empty-icon">📚</span><p>Is semester mein koi subject nahi add kiya gaya abhi.</p></div>`;
    return;
  }
  el.innerHTML = allSubjects.map(s => `
    <div class="subject-card glass animate-in" onclick="openSubjectDetail(${s.id}, '${escHtml(s.name)}', '${escHtml(s.code)}')">
      <div class="subject-card-header">
        <div>
          <div class="subject-code">${escHtml(s.code)}</div>
          <div class="subject-name">${escHtml(s.name)}</div>
          <div class="subject-meta">👨‍🏫 ${escHtml(s.professor_name)} &nbsp;|&nbsp; ${s.credits} Credits</div>
        </div>
        <div id="subPct${s.id}" class="badge badge-accent">…</div>
      </div>
      <div class="progress-wrap">
        <div class="progress-fill" id="subBar${s.id}" style="width:0%"></div>
      </div>
      <div class="progress-label">
        <span id="subDone${s.id}">Loading…</span>
        <span class="btn btn-primary btn-sm">Kholo →</span>
      </div>
    </div>
  `).join('');

  // Load progress for each subject
  allSubjects.forEach(s => loadSubjectProgress(s.id));
}

async function loadSubjectProgress(subjectId) {
  const data = await api({ action: 'get_topics', subject_id: subjectId });
  const topics = data.topics || [];
  subjectTopics[subjectId] = topics;
  const total = topics.length;
  const done  = topics.filter(t => +t.is_done).length;
  const pct   = total ? Math.round((done/total)*100) : 0;

  const barEl  = document.getElementById('subBar'  + subjectId);
  const pctEl  = document.getElementById('subPct'  + subjectId);
  const doneEl = document.getElementById('subDone' + subjectId);
  if (barEl)  barEl.style.width  = pct + '%';
  if (pctEl)  pctEl.textContent  = pct + '%';
  if (doneEl) doneEl.textContent = `${done}/${total} topics`;

  if (pctEl) {
    pctEl.className = `badge ${pct>=80?'badge-success':pct>=40?'badge-warning':'badge-danger'}`;
  }
  return { total, done, pct };
}

async function updateStats() {
  let totalTopics = 0, doneTotals = 0;
  document.getElementById('statSubjects').textContent = allSubjects.length;
  // wait for all to load
  await Promise.all(allSubjects.map(async s => {
    const d = await api({ action: 'get_topics', subject_id: s.id });
    const ts = d.topics || [];
    totalTopics += ts.length;
    doneTotals  += ts.filter(t => +t.is_done).length;
  }));
  document.getElementById('statTopics').textContent  = totalTopics;
  document.getElementById('statDone').textContent    = doneTotals;
  document.getElementById('statPct').textContent     = totalTopics
    ? Math.round((doneTotals/totalTopics)*100) + '%'
    : '0%';
}

async function renderOverviewSubjects() {
  const el = document.getElementById('overviewSubjects');
  if (!allSubjects.length) {
    el.innerHTML = `<p class="text-muted">Koi subject nahi mila semester ${MY_SEM} mein.</p>`;
    return;
  }
  el.innerHTML = allSubjects.map(s => `
    <div style="margin-bottom:16px;">
      <div class="progress-label" style="margin-bottom:6px;">
        <span style="font-weight:700;font-size:.9rem;">${escHtml(s.name)}</span>
        <span id="ovPct${s.id}" class="badge badge-accent">…</span>
      </div>
      <div class="progress-wrap">
        <div class="progress-fill" id="ovBar${s.id}" style="width:0%"></div>
      </div>
    </div>
  `).join('');

  allSubjects.forEach(async s => {
    const d = await api({ action: 'get_topics', subject_id: s.id });
    const ts = d.topics || [];
    const total = ts.length, done = ts.filter(t=>+t.is_done).length;
    const pct = total ? Math.round((done/total)*100) : 0;
    const barEl = document.getElementById('ovBar' + s.id);
    const pctEl = document.getElementById('ovPct' + s.id);
    if (barEl) barEl.style.width = pct + '%';
    if (pctEl) { pctEl.textContent = pct+'%'; pctEl.className = `badge ${pct>=80?'badge-success':pct>=40?'badge-warning':'badge-danger'}`; }
  });
}

async function openSubjectDetail(id, name, code) {
  // Show detail panel, hide grid
  document.getElementById('studentSubjectsGrid').style.display = 'none';
  const panel = document.getElementById('topicDetailPanel');
  panel.classList.add('open');
  document.getElementById('detailSubjectName').textContent = `${code} — ${name}`;
  document.getElementById('detailTopics').innerHTML = '<div class="spinner" style="margin:30px auto;"></div>';

  const data   = await api({ action: 'get_topics', subject_id: id });
  const topics = data.topics || [];
  const total  = topics.length;
  const done   = topics.filter(t => +t.is_done).length;
  const pct    = total ? Math.round((done/total)*100) : 0;
  document.getElementById('detailProgress').textContent = `${done}/${total} · ${pct}%`;
  document.getElementById('detailProgressBar').style.width = pct + '%';

  if (!topics.length) {
    document.getElementById('detailTopics').innerHTML =
      `<div class="empty-state"><span class="empty-icon">📄</span><p>Professor ne abhi topics nahi daale.</p></div>`;
    return;
  }

  // Group by unit
  const units = {};
  topics.forEach(t => {
    const key = `${t.unit_no}||${t.unit_name}`;
    if (!units[key]) units[key] = [];
    units[key].push(t);
  });

  document.getElementById('detailTopics').innerHTML = Object.entries(units).map(([key, ts]) => {
    const [unitNo, unitName] = key.split('||');
    return `
      <div class="unit-group" style="margin-bottom:20px;">
        <div class="unit-header">Unit ${unitNo}: ${escHtml(unitName)}</div>
        ${ts.map(t => `
          <div class="topic-item ${+t.is_done?'done':''}" id="ti${t.id}">
            <label class="check-wrap" style="flex:1;cursor:pointer;">
              <input type="checkbox" class="check-input" ${+t.is_done?'checked':''}
                     onchange="toggleTopic(${t.id}, ${id}, this.checked)">
              <div class="check-box"></div>
              <span class="check-label">${escHtml(t.topic)}</span>
            </label>
          </div>
        `).join('')}
      </div>
    `;
  }).join('');

  panel.dataset.subjectId = id;
}

async function toggleTopic(topicId, subjectId, isDone) {
  const data = await api({ action:'toggle_topic', topic_id: topicId, is_done: isDone?1:0 }, 'POST');
  if (data.success) {
    const el = document.getElementById('ti' + topicId);
    if (el) el.classList.toggle('done', isDone);
    // Refresh progress bar in detail panel
    const pData = await api({ action: 'get_topics', subject_id: subjectId });
    const ts = pData.topics || [];
    const total = ts.length, done = ts.filter(t=>+t.is_done).length;
    const pct = total ? Math.round((done/total)*100) : 0;
    document.getElementById('detailProgress').textContent = `${done}/${total} · ${pct}%`;
    document.getElementById('detailProgressBar').style.width = pct + '%';
    // Also update grid bars
    const barEl = document.getElementById('subBar'+subjectId);
    const pctEl = document.getElementById('subPct'+subjectId);
    const doneEl= document.getElementById('subDone'+subjectId);
    if(barEl) barEl.style.width = pct+'%';
    if(pctEl) { pctEl.textContent=pct+'%'; pctEl.className=`badge ${pct>=80?'badge-success':pct>=40?'badge-warning':'badge-danger'}`; }
    if(doneEl) doneEl.textContent = `${done}/${total} topics`;
    toast(isDone ? '✅ Topic complete!' : 'Topic unchecked', isDone?'success':'info');
  }
}

// Back button
document.getElementById('backToSubjects').addEventListener('click', () => {
  document.getElementById('topicDetailPanel').classList.remove('open');
  document.getElementById('studentSubjectsGrid').style.display = '';
});

const sectionLoaders = {
  'overview':      () => {},
  'subjects':      () => {},
  'announcements': async () => {
    const data = await api({ action: 'get_announcements', semester: MY_SEM });
    renderAnnounces(data.announcements || [], document.getElementById('studentAnnounceList'));
  }
};

// Initial load
loadStudentData();
<?php endif; ?>
</script>
</body>
</html>
