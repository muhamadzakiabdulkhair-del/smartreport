<?php

$current = basename($_SERVER['PHP_SELF']);

?>

<div class="sidebar">

<h4>
<i class="bi bi-shield-check"></i>
AdminPanel
</h4>

<a class="<?= $current == 'dashboard.php' ? 'active' : '' ?>"
href="/smartreport/admin/dashboard.php">

<i class="bi bi-grid"></i>
Dashboard

</a>

<a class="<?= $current == 'index.php' ? 'active' : '' ?>"
href="/smartreport/admin/reports/index.php">

<i class="bi bi-clipboard-data"></i>
Kelola Laporan

</a>

<a href="/smartreport/user/reports/map.php">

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