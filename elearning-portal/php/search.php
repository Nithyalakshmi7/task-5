<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$q = sanitize($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode([]); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT c.id, c.title, c.level, c.price, cat.name as category FROM courses c LEFT JOIN categories cat ON c.category_id=cat.id WHERE c.status='active' AND (c.title LIKE ? OR c.description LIKE ?) LIMIT 6");
$like = "%$q%";
$stmt->bind_param('ss', $like, $like);
$stmt->execute();
echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
