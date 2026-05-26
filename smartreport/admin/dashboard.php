<?php

require '../config/auth.php';
require '../config/database.php';

$totalUser =
$pdo->query("SELECT COUNT(*) FROM users")
->fetchColumn();

$totalReports =
$pdo->query("SELECT COUNT(*) FROM reports")
->fetchColumn();

$totalProcess =
$pdo->query("
SELECT COUNT(*)
FROM reports
WHERE status='Diproses'
")->fetchColumn();

$totalDone =
$pdo->query("
SELECT COUNT(*)
FROM reports
WHERE status='Selesai'
")->fetchColumn();

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<div class="main-content">

<h1 class="mb-4">
Dashboard Admin
</h1>

<!-- STATISTIK -->

<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="card-modern">

<h6>Total User</h6>

<h2>
<?= $totalUser ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-modern">

<h6>Total Laporan</h6>

<h2>
<?= $totalReports ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-modern">

<h6>Diproses</h6>

<h2>
<?= $totalProcess ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-modern">

<h6>Selesai</h6>

<h2>
<?= $totalDone ?>
</h2>

</div>

</div>

</div>

<!-- CHART -->

<div class="card-modern">

<h5 class="mb-4">
Analytics Laporan
</h5>

<canvas id="adminChart"></canvas>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const adminChart =
document.getElementById('adminChart');

new Chart(adminChart, {

type:'doughnut',

data:{

labels:[
'Diproses',
'Selesai'
],

datasets:[{

data:[
<?= $totalProcess ?>,
<?= $totalDone ?>
]

}]

}

});

</script>

<?php include '../includes/footer.php'; ?>