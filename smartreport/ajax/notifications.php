<?php
require '../config/auth.php';
require '../config/database.php';

$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
SELECT * FROM notifications
WHERE user_id=?
ORDER BY created_at DESC
LIMIT 5
");

$stmt->execute([$user_id]);

$data = $stmt->fetchAll();

echo json_encode($data);