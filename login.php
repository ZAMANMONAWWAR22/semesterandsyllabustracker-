<?php
// ============================================================
//  login.php  —  Login + Signup (Combined Page)
// ============================================================
require_once __DIR__ . '/auth.php';
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error   = '';
$success = '';
$tab     = $_GET['tab'] ?? 'login';   // 'login' | 'signup'

// ── Handle POST ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? 'login';

    if ($formType === 'login') {
        $email    = trim($_POST['email']    ?? '');
        $password =      $_POST['password'] ?? '';
        $result   = loginUser($email, $password);
        if ($result['success']) {
            header('Location: dashboard.php');
            exit;
        }
        $error = $result['message'];
        $tab   = 'login';

    } elseif ($formType === 'signup') {
        $name     = trim($_POST['name']       ?? '');
        $email    = trim($_POST['email']      ?? '');
        $password =      $_POST['password']   ?? '';
        $confirm  =      $_POST['confirm']    ?? '';
        $role     =      $_POST['role']       ?? 'student';
        $semester = ($role === 'student') ? (int)($_POST['semester'] ?? 1) : null;

        if (!$name || !$email || !$password) {
            $error = 'Saari required fields bharein.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords match nahi kar rahe.';
        } elseif (strlen($password) < 6) {
            $error = 'Password kam se kam 6 characters ka hona chahiye.';
        } else {
            $result = registerUser($name, $email, $password, $role, $semester);
            if ($result['success']) {
                $success = '✅ Account ban gaya! Ab login karein.';
                $tab = 'login';
            } else {
                $error = $result['message'];
                $tab   = 'signup';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hi" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — SyllaTrack</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="aurora-3"></div>

<!-- Theme toggle (top-right fixed) -->
<div style="position:fixed;top:18px;right:22px;z-index:200;display:flex;align-items:center;gap:8px;">
  <span style="font-size:.85rem;">☀️</span>
  <div class="theme-toggle" id="themeToggle"></div>
  <span style="font-size:.85rem;">🌙</span>
</div>

<div class="auth-page">
  <div class="auth-card glass animate-in">

    <!-- Logo -->
    <div class="auth-logo">
      <div class="auth-logo-icon">📚</div>
      <h1 class="auth-title">SyllaTrack</h1>
      <p class="auth-sub">Semester &amp; Syllabus Tracker</p>
    </div>

    <!-- Tabs -->
    <div class="auth-tabs">
      <button class="auth-tab <?= $tab==='login'  ? 'active' : '' ?>" data-tab="login"  type="button">🔑 Login</button>
      <button class="auth-tab <?= $tab==='signup' ? 'active' : '' ?>" data-tab="signup" type="button">✨ Sign Up</button>
    </div>

    <!-- Alerts -->
    <?php if ($error):   ?><div class="alert alert-danger">  ⚠️ <?= htmlspecialchars($error)   ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success">     <?= htmlspecialchars($success) ?></div><?php endif; ?>

    <!-- ── LOGIN FORM ── -->
    <form class="auth-form tab-content <?= $tab==='login' ? '' : 'hidden' ?>" id="loginForm" method="POST" action="login.php">
      <input type="hidden" name="form_type" value="login">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input class="form-input" type="email" name="email" placeholder="apka@email.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:13px;">
        🚀 Login Karein
      </button>
      <p class="text-muted text-center mt-8">
        Account nahi hai? <a href="#" class="switch-tab" data-tab="signup">Sign Up karein →</a>
      </p>
    </form>

    <!-- ── SIGNUP FORM ── -->
    <form class="auth-form tab-content <?= $tab==='signup' ? '' : 'hidden' ?>" id="signupForm" method="POST" action="login.php">
      <input type="hidden" name="form_type" value="signup">
      <input type="hidden" name="role" id="roleInput" value="student">

      <div class="form-group">
        <label class="form-label">Aap Kaun Hain?</label>
        <div class="role-selector">
          <div class="role-btn selected" data-role="student" onclick="selectRole('student')">
            <span class="role-icon">🎓</span>Student
          </div>
          <div class="role-btn" data-role="professor" onclick="selectRole('professor')">
            <span class="role-icon">👨‍🏫</span>Professor
          </div>
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Poora Naam</label>
          <input class="form-input" type="text" name="name" placeholder="Aapka naam" required
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group" id="semesterGroup">
          <label class="form-label">Semester</label>
          <select class="form-select" name="semester">
            <?php for($i=1;$i<=8;$i++): ?>
              <option value="<?=$i?>" <?= (($_POST['semester']??1)==$i)?'selected':'' ?>>Semester <?=$i?></option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input class="form-input" type="email" name="email" placeholder="apka@email.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" name="password" placeholder="Min 6 characters" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input class="form-input" type="password" name="confirm" placeholder="Dobara likhein" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:13px;">
        ✨ Account Banayein
      </button>
      <p class="text-muted text-center mt-8">
        Already account hai? <a href="#" class="switch-tab" data-tab="login">Login karein →</a>
      </p>
    </form>

    <div class="divider"></div>
    <p class="text-muted text-center" style="font-size:.78rem;">
      Demo: <strong>prof@demo.com</strong> / <strong>student@demo.com</strong> | pass: demo123
    </p>
  </div>
</div>

<script>
// Theme
const saved = localStorage.getItem('sst-theme') || 'light';
document.documentElement.setAttribute('data-theme', saved);
document.getElementById('themeToggle').addEventListener('click', () => {
  const cur  = document.documentElement.getAttribute('data-theme');
  const next = cur === 'dark' ? 'light' : 'dark';
  document.documentElement.setAttribute('data-theme', next);
  localStorage.setItem('sst-theme', next);
});

// Tab switching
document.querySelectorAll('.auth-tab, .switch-tab').forEach(el => {
  el.addEventListener('click', e => {
    e.preventDefault();
    const tab = el.dataset.tab;
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === tab));
    document.querySelectorAll('.tab-content').forEach(f => f.classList.toggle('hidden', !f.id.startsWith(tab)));
  });
});

// Role selection
function selectRole(role) {
  document.querySelectorAll('.role-btn').forEach(b => b.classList.toggle('selected', b.dataset.role === role));
  document.getElementById('roleInput').value = role;
  document.getElementById('semesterGroup').style.display = role === 'student' ? '' : 'none';
}
<?php if(($tab==='signup') && ($_POST['role']??'student')==='professor'): ?>
selectRole('professor');
<?php endif; ?>
</script>
</body>
</html>
