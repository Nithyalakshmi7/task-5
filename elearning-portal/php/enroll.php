<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'Please login to enroll.']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false]); exit; }

$course_id = (int)($_POST['course_id'] ?? 0);
if (!$course_id) { echo json_encode(['success'=>false,'message'=>'Invalid course.']); exit; }

$db = getDB();
$stmt = $db->prepare("INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?,?)");
$stmt->bind_param('ii', $_SESSION['user_id'], $course_id);
$stmt->execute();

echo json_encode(['success'=>true,'message'=>'Enrolled successfully!']);
