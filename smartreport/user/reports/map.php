<?php

require '../../config/auth.php';
require '../../config/database.php';

$stmt = $pdo->query("
SELECT * FROM reports
WHERE latitude IS NOT NULL
");

$data = $stmt->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar_user.php';

?>

<!-- LEAFLET CSS -->
<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<div class="main-content">

<h1 class="mb-4">
Peta Laporan
</h1>

<div id="map"></div>

</div>

<style>

#map{
height:600px;
width:100%;
border-radius:20px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

</style>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([-6.7,108.5], 12);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);

<?php foreach($data as $d): ?>

L.marker([
<?= $d['latitude'] ?>,
<?= $d['longitude'] ?>
])

.addTo(map)

.bindPopup(`
<b><?= $d['judul'] ?></b><br>
<?= $d['kategori'] ?><br>
<?= $d['status'] ?>
`);

<?php endforeach; ?>

</script>

<?php include '../../includes/footer.php'; ?>