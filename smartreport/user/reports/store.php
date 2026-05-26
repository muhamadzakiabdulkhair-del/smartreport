<?php
require '../../config/auth.php';
require '../../config/database.php';

$user_id = $_SESSION['user']['id'];

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

$stmt = $pdo->prepare("
INSERT INTO reports
(user_id,kategori,judul,deskripsi,latitude,longitude)
VALUES(?,?,?,?,?,?)
");

$stmt->execute([
$user_id,
$kategori,
$judul,
$deskripsi,
$latitude,
$longitude
]);

$report_id = $pdo->lastInsertId();

/* UPLOAD MULTI IMAGE */
foreach($_FILES['images']['tmp_name'] as $key => $tmp){

$fileName = time().'_'.$_FILES['images']['name'][$key];

move_uploaded_file($tmp, "../../uploads/".$fileName);

$stmt = $pdo->prepare("
INSERT INTO report_images
(report_id,image_path)
VALUES(?,?)
");

$stmt->execute([
$report_id,
$fileName
]);

}

/* LOG */
$stmt = $pdo->prepare("
INSERT INTO activity_logs (user_id, aktivitas)
VALUES (?,?)
");

$stmt->execute([
$user_id,
"Membuat laporan baru"
]);

header("Location: index.php");
exit;