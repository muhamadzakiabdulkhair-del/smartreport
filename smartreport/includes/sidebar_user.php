<?php

$current = basename($_SERVER['PHP_SELF']);

?>

<div class="sidebar">

<h4>
<i class="bi bi-buildings"></i>
SmartReport
</h4>

<a class="<?= $current == 'dashboard.php' ? 'active' : '' ?>"
href="/smartreport/user/dashboard.php">

<i class="bi bi-grid"></i>
Dashboard

</a>

<a class="<?= $current == 'index.php' ? 'active' : '' ?>"
href="/smartreport/user/reports/index.php">

<i class="bi bi-clipboard-data"></i>
Laporan Saya

</a>

<a class="<?= $current == 'create.php' ? 'active' : '' ?>"
href="/smartreport/user/reports/create.php">

<i class="bi bi-plus-circle"></i>
Buat Laporan

</a>

<a class="<?= $current == 'map.php' ? 'active' : '' ?>"
href="/smartreport/user/reports/map.php">

<i class="bi bi-geo-alt"></i>
Peta Laporan

</a>

<div class="sidebar-bottom">

<a href="/smartreport/logout.php">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>

</div>

</div>