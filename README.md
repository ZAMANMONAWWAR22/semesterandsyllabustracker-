# 📚 Semester & Syllabus Tracker — Setup Guide

## Files Structure
```
semester-tracker/
├── schema.sql          ← Database tables (run this first)
├── db.php              ← DB connection config
├── auth.php            ← Session & authentication helpers
├── handler.php         ← AJAX/API handler (all server actions)
├── style.css           ← Full CSS (glassmorphism + dark/light mode)
├── index.php           ← Landing page
├── login.php           ← Login + Signup page
└── dashboard.php       ← Student & Professor dashboard
```

## ⚙️ Setup Steps

### Step 1 — Database
1. MySQL mein login karein (phpMyAdmin ya CLI)
2. `schema.sql` import/run karein:
   ```bash
   mysql -u root -p < schema.sql
   ```

### Step 2 — Config
`db.php` open karein aur apni credentials fill karein:
```php
define('DB_USER', 'root');    // apna MySQL username
define('DB_PASS', '');        // apna MySQL password
```

### Step 3 — Server
XAMPP / WAMP / Laragon mein `htdocs` folder mein:
```
htdocs/
└── semester-tracker/    ← sara code yahaan
```
Browser mein: `http://localhost/semester-tracker/`

### Step 4 — Demo Accounts
Schema mein demo accounts hain. **Lekin pehle real passwords set karein:**

PHP mein run karein:
```php
echo password_hash('demo123', PASSWORD_BCRYPT);
```
Output ko `users` table mein professor aur student dono ke liye update karein.

Ya direct PHP se:
```php
$db->prepare("UPDATE users SET password = ? WHERE email = ?")
   ->execute([password_hash('demo123', PASSWORD_BCRYPT), 'prof@demo.com']);
```

---

## 🎯 Features Implemented

### 🎓 Student Dashboard
- [x] Semester-wise subject list
- [x] Topic-wise progress bars (live update)
- [x] Checkboxes to mark topics complete/incomplete
- [x] Overview with stats (total subjects, topics, % progress)
- [x] Announcements feed

### 👨‍🏫 Professor Dashboard
- [x] Subject create karna (code, name, semester, credits)
- [x] Topics add karna (unit-wise)
- [x] Topic delete karna
- [x] Announcements post karna (global ya subject-specific)

### 🎨 UI/UX
- [x] Glassmorphism design
- [x] Dark / Light Mode toggle (LocalStorage persist)
- [x] Fully responsive (mobile + desktop)
- [x] Aurora background animation
- [x] Toast notifications
- [x] Smooth transitions & animations
- [x] Role-based navigation

---

## 🔒 Security Notes
- Passwords bcrypt se hash hote hain
- PDO prepared statements use hoti hain (SQL injection safe)
- Session-based authentication
- Role verification har protected action pe hoti hai

Production ke liye additionally add karein:
- CSRF tokens on all forms
- Rate limiting on login
- HTTPS enforcement
- Input sanitization aur validation (server side)
