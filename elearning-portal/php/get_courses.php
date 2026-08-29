<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$cat = sanitize($_GET['cat'] ?? '');
$db = getDB();

if ($cat) {
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id=cat.id WHERE c.status='active' AND cat.slug=? ORDER BY c.created_at DESC");
    $stmt->bind_param('s', $cat);
} else {
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id=cat.id WHERE c.status='active' ORDER BY c.created_at DESC LIMIT 9");
}
$stmt->execute();
echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
