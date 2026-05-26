<?php
require '../../config/auth.php';
require '../../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM reports WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

/* ambil gambar */
$stmt2 = $pdo->prepare("SELECT * FROM report_images WHERE report_id=?");
$stmt2->execute([$id]);
$images = $stmt2->fetchAll();

include '../../includes/header.php';
?>

<div class="container mt-5">

<h3><?= $data['judul'] ?></h3>

<p><b>Kategori:</b> <?= $data['kategori'] ?></p>
<p><b>Status:</b> <?= $data['status'] ?></p>
<p><?= $data['deskripsi'] ?></p>

<hr>

<h5>Foto</h5>

<?php foreach($images as $img): ?>
    <img src="../../uploads/<?= $img['image_path'] ?>" width="150" class="rounded m-2">
<?php endforeach; ?>

<hr>

<h5>Timeline Status</h5>

<ul class="list-group">

<li class="list-group-item">Menunggu</li>
<li class="list-group-item">Diverifikasi</li>
<li class="list-group-item">Diproses</li>
<li class="list-group-item">Selesai</li>

</ul>

</div>

</body>
</html>