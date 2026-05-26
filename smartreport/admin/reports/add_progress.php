<?php
require '../../config/database.php';

$report_id = $_POST['report_id'];
$status = $_POST['status'];
$catatan = $_POST['catatan'];

$stmt = $pdo->prepare("
INSERT INTO report_progress
(report_id, status, catatan)
VALUES (?,?,?)
");

$stmt->execute([
$report_id,
$status,
$catatan
]);

echo json_encode(["success"=>true]);