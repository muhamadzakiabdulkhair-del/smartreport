<?php
require '../../config/database.php';

$id = $_POST['id'];
$status = $_POST['status'];

/* update status */
$stmt = $pdo->prepare("
UPDATE reports SET status=? WHERE id=?
");
$stmt->execute([$status,$id]);

/* ambil user */
$stmt = $pdo->prepare("
SELECT user_id FROM reports WHERE id=?
");
$stmt->execute([$id]);

$user = $stmt->fetch();

/* notifikasi lebih detail */
$message = "Status laporan kamu berubah menjadi: $status";

$stmt = $pdo->prepare("
INSERT INTO notifications (user_id, pesan)
VALUES (?,?)
");

$stmt->execute([$user['user_id'],$message]);

echo json_encode(["success"=>true]);