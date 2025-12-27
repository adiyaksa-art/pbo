<?php
require_once __DIR__ . '/../models/Sale.php';

$date_from = $_GET['from'] ?? date('Y-m-01');
$date_to   = $_GET['to'] ?? date('Y-m-d');

$data = Sale::reportByDate($date_from, $date_to);
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h1>Laporan Penjualan</h1>

  <form class="row g-2 mb-3">
    <div class="col-auto">
      <input type="date" name="from" value="<?= htmlspecialchars($date_from) ?>" class="form-control">
    </div>
    <div class="col-auto">
      <input type="date" name="to" value="<?= htmlspecialchars($date_to) ?>" class="form-control">
    </div>
    <div class="col-auto">
      <button class="btn btn-secondary">Filter</button>
    </div>
  </form>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Tanggal</th><th>Customer</th><th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php $grand = 0; ?>
      <?php foreach ($data as $row): ?>
        <?php $grand += $row['total']; ?>
        <tr>
          <td><?= htmlspecialchars($row['tanggal']) ?></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= number_format($row['total'],0,',','.') ?></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="2">Grand Total</th>
        <th><?= number_format($grand,0,',','.') ?></th>
      </tr>
    </tbody>
  </table>
</body>
</html>
