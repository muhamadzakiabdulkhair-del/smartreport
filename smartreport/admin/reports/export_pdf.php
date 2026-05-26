<?php
require '../../config/database.php';

require '../../vendor/autoload.php';

use Dompdf\Dompdf;

$stmt = $pdo->query("
SELECT * FROM reports
");

$data = $stmt->fetchAll();

$html = "<h2>Data Laporan SmartReport</h2><table border='1'>";

$html .= "<tr><th>Judul</th><th>Kategori</th><th>Status</th></tr>";

foreach($data as $d){
$html .= "<tr>
<td>{$d['judul']}</td>
<td>{$d['kategori']}</td>
<td>{$d['status']}</td>
</tr>";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan.pdf");