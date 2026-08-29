<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false]); exit;
}

$lesson_id = (int)($_POST['lesson_id'] ?? 0);
$course_id = (int)($_POST['course_id'] ?? 0);
$uid = $_SESSION['user_id'];
$db = getDB();

// Mark lesson complete
$stmt = $db->prepare("INSERT INTO lesson_progress (user_id, lesson_id, completed, completed_at) VALUES (?,?,1,NOW()) ON DUPLICATE KEY UPDATE completed=1, completed_at=NOW()");
$stmt->bind_param('ii', $uid, $lesson_id);
$stmt->execute();

// Calculate progress
$total = $db->prepare("SELECT COUNT(*) FROM lessons WHERE course_id=?");
$total->bind_param('i', $course_id);
$total->execute();
$total = $total->get_result()->fetch_row()[0];

$done = $db->prepare("SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l ON lp.lesson_id=l.id WHERE lp.user_id=? AND l.course_id=? AND lp.completed=1");
$done->bind_param('ii', $uid, $course_id);
$done->execute();
$done = $done->get_result()->fetch_row()[0];

$progress = $total > 0 ? round(($done / $total) * 100) : 0;

// Update enrollment progress
$upd = $db->prepare("UPDATE enrollments SET progress=?, completed=? WHERE user_id=? AND course_id=?");
$completed = ($progress >= 100) ? 1 : 0;
$upd->bind_param('iiii', $progress, $completed, $uid, $course_id);
$upd->execute();

echo json_encode(['success'=>true,'progress'=>$progress]);
