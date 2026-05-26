<?php

require '../../config/auth.php';
require '../../config/database.php';

$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
SELECT * FROM reports
WHERE user_id=?
");

$stmt->execute([$user_id]);

$reports = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar_user.php';

?>

<div class="main-content">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<h2>Laporan Saya</h2>

<a href="create.php"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>
Tambah Laporan

</a>

</div>

<div class="card-modern">

<table class="table
table-hover
datatable">

<thead>

<tr>

<th>Judul</th>
<th>Kategori</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php foreach($reports as $r): ?>

<tr>

<td>

<a href="detail.php?id=<?= $r['id'] ?>">

<?= $r['judul'] ?>

</a>

</td>

<td>
<?= $r['kategori'] ?>
</td>

<td>

<span class="badge bg-primary">

<?= $r['status'] ?>

</span>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php include '../../includes/footer.php'; ?>