<?php
// ============================================================
//  handler.php  —  AJAX / Form Handler
// ============================================================

require_once __DIR__ . '/auth.php';
requireLogin();

header('Content-Type: application/json');
$db     = getDB();
$user   = currentUser();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// -------------------------------------------------------
//  Helper
// -------------------------------------------------------
function jsonOut(array $data): void {
    echo json_encode($data);
    exit;
}

// -------------------------------------------------------
//  STUDENT ACTIONS
// -------------------------------------------------------
if ($action === 'toggle_topic') {
    $topicId = (int)($_POST['topic_id'] ?? 0);
    $isDone  = (int)($_POST['is_done'] ?? 0);

    $stmt = $db->prepare(
        "INSERT INTO student_progress (student_id, topic_id, is_done, done_at)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE is_done = ?, done_at = ?"
    );
    $doneAt = $isDone ? date('Y-m-d H:i:s') : null;
    $stmt->execute([$user['id'], $topicId, $isDone, $doneAt, $isDone, $doneAt]);
    jsonOut(['success' => true]);
}

if ($action === 'get_subjects') {
    $semester = (int)($_GET['semester'] ?? $user['semester'] ?? 1);
    $stmt = $db->prepare(
        "SELECT s.*, u.name AS professor_name FROM subjects s
         JOIN users u ON u.id = s.professor_id
         WHERE s.semester = ?
         ORDER BY s.name"
    );
    $stmt->execute([$semester]);
    jsonOut(['subjects' => $stmt->fetchAll()]);
}

if ($action === 'get_topics') {
    $subjectId = (int)($_GET['subject_id'] ?? 0);
    $stmt = $db->prepare(
        "SELECT t.*,
                COALESCE(p.is_done, 0) AS is_done
         FROM syllabus_topics t
         LEFT JOIN student_progress p
           ON p.topic_id = t.id AND p.student_id = ?
         WHERE t.subject_id = ?
         ORDER BY t.unit_no, t.sort_order, t.id"
    );
    $stmt->execute([$user['id'], $subjectId]);
    jsonOut(['topics' => $stmt->fetchAll()]);
}

// -------------------------------------------------------
//  PROFESSOR ACTIONS
// -------------------------------------------------------
if ($action === 'add_subject') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $name   = trim($_POST['name']        ?? '');
    $code   = trim($_POST['code']        ?? '');
    $sem    = (int)($_POST['semester']   ?? 1);
    $desc   = trim($_POST['description'] ?? '');
    $credits= (int)($_POST['credits']    ?? 3);

    if (!$name || !$code) jsonOut(['error' => 'Name aur Code required hain.']);

    $stmt = $db->prepare(
        "INSERT INTO subjects (professor_id, name, code, semester, description, credits)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$user['id'], $name, $code, $sem, $desc, $credits]);
    jsonOut(['success' => true, 'id' => $db->lastInsertId()]);
}

if ($action === 'add_topic') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $subjectId = (int)($_POST['subject_id'] ?? 0);
    $unitNo    = (int)($_POST['unit_no']    ?? 1);
    $unitName  = trim($_POST['unit_name']   ?? '');
    $topic     = trim($_POST['topic']       ?? '');

    if (!$subjectId || !$unitName || !$topic) jsonOut(['error' => 'Saari fields required hain.']);

    $stmt = $db->prepare(
        "INSERT INTO syllabus_topics (subject_id, unit_no, unit_name, topic)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$subjectId, $unitNo, $unitName, $topic]);
    jsonOut(['success' => true, 'id' => $db->lastInsertId()]);
}

if ($action === 'delete_topic') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $topicId = (int)($_POST['topic_id'] ?? 0);
    $db->prepare("DELETE FROM syllabus_topics WHERE id = ?")->execute([$topicId]);
    jsonOut(['success' => true]);
}

if ($action === 'add_announcement') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $title     = trim($_POST['title']      ?? '');
    $body      = trim($_POST['body']       ?? '');
    $subjectId = (int)($_POST['subject_id'] ?? 0) ?: null;

    if (!$title || !$body) jsonOut(['error' => 'Title aur Body required hain.']);

    $stmt = $db->prepare(
        "INSERT INTO announcements (professor_id, subject_id, title, body)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$user['id'], $subjectId, $title, $body]);
    jsonOut(['success' => true]);
}

if ($action === 'get_announcements') {
    $semester = (int)($_GET['semester'] ?? $user['semester'] ?? 1);
    $stmt = $db->prepare(
        "SELECT a.*, u.name AS professor_name, s.name AS subject_name
         FROM announcements a
         JOIN users u ON u.id = a.professor_id
         LEFT JOIN subjects s ON s.id = a.subject_id
         WHERE a.subject_id IS NULL
            OR a.subject_id IN (SELECT id FROM subjects WHERE semester = ?)
         ORDER BY a.created_at DESC
         LIMIT 20"
    );
    $stmt->execute([$semester]);
    jsonOut(['announcements' => $stmt->fetchAll()]);
}

if ($action === 'get_prof_subjects') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $stmt = $db->prepare(
        "SELECT s.*, COUNT(t.id) AS topic_count
         FROM subjects s
         LEFT JOIN syllabus_topics t ON t.subject_id = s.id
         WHERE s.professor_id = ?
         GROUP BY s.id ORDER BY s.semester, s.name"
    );
    $stmt->execute([$user['id']]);
    jsonOut(['subjects' => $stmt->fetchAll()]);
}

if ($action === 'get_prof_topics') {
    if ($user['role'] !== 'professor') jsonOut(['error' => 'Unauthorized']);
    $subjectId = (int)($_GET['subject_id'] ?? 0);
    $stmt = $db->prepare(
        "SELECT * FROM syllabus_topics WHERE subject_id = ?
         ORDER BY unit_no, sort_order, id"
    );
    $stmt->execute([$subjectId]);
    jsonOut(['topics' => $stmt->fetchAll()]);
}

jsonOut(['error' => 'Unknown action']);
