<?php

require '../../config/auth.php';
require '../../config/database.php';

$stmt = $pdo->query("
SELECT reports.*, users.nama
FROM reports
JOIN users
ON reports.user_id = users.id
ORDER BY reports.id DESC
");

$reports = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';

?>

<div class="main-content">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<h2>
Kelola Laporan
</h2>

</div>

<div class="card-modern">

<table class="table
table-hover
datatable">

<thead>

<tr>

<th>Pelapor</th>
<th>Judul</th>
<th>Kategori</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php foreach($reports as $r): ?>

<tr>

<td>
<?= $r['nama'] ?>
</td>

<td>
<?= $r['judul'] ?>
</td>

<td>
<?= $r['kategori'] ?>
</td>

<td>

<span class="badge bg-primary">

<?= $r['status'] ?>

</span>

</td>

<td>

<a href="update_status.php?id=<?= $r['id'] ?>"
class="btn btn-sm btn-primary">

Update

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php include '../../includes/footer.php'; ?>