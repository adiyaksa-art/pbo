<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/SaleItem.php';
require_once __DIR__ . '/../core/PaymentMethod.php';

$products     = Product::all();
$customers    = customer::all();
$errors       = [];
$success      = false;
$totalAsli    = 0;
$totalBayar   = 0;
$metodeLabel  = '';
$selectedCust = null;
$selectedPay  = 'cash';

// proses submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['customer_id'])) {
            throw new RuntimeException("Customer wajib dipilih.");
        }

        $customer_id = (int)$_POST['customer_id'];
        $tanggal     = date('Y-m-d');

        $sale = new Sale($customer_id, $tanggal);

        // baca item
        if (!isset($_POST['product_id'], $_POST['qty'], $_POST['price'], $_POST['product_name'])) {
            throw new RuntimeException("Data item tidak lengkap.");
        }

        $adaItem = false;
        foreach ($_POST['product_id'] as $idx => $pid) {
            $pid = (int)$pid;
            $qty = isset($_POST['qty'][$idx]) ? (int)$_POST['qty'][$idx] : 0;

            if ($qty <= 0) {
                continue;
            }
            $adaItem = true;

            $namaBarang = (string)$_POST['product_name'][$idx];
            $harga      = (float)$_POST['price'][$idx];

            $item = new SaleItem(
                $pid,
                $namaBarang,
                $harga,
                $qty
            );
            $sale->addItem($item);
        }

        if (!$adaItem) {
            throw new RuntimeException("Minimal 1 barang harus diisi qty > 0.");
        }

        // pilih metode pembayaran (polimorfisme)
        $paymentMethod = $_POST['payment_method'] ?? 'cash';
        $selectedPay   = $paymentMethod;

        switch ($paymentMethod) {
            case 'card':
                $method = new CardPayment();
                break;
            case 'ewallet':
                $method = new EWalletPayment();
                break;
            default:
                $method = new CashPayment();
        }

        // simpan ke database
        $sale->save();

        $totalAsli   = $sale->getTotal();
        $totalBayar  = $method->calculatePayable($totalAsli);
        $metodeLabel = $method->getName();
        $success     = true;
        $selectedCust = $customer_id;

    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

?>



//TAMPILAN INPUT PENJUALAN  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penjualan</title>
    <!-- BOOTSTRAP DARI CDN -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
</head>
<body class="bg-light">
    <div class="container py-4">
        <h1 class="mb-4">Transaksi Penjualan (POS Sederhana)</h1>

        <!-- Notifikasi error -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Notifikasi sukses -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <h5 class="alert-heading">Transaksi berhasil disimpan!</h5>
                <p class="mb-1">
                    Metode Pembayaran:
                    <strong><?= htmlspecialchars($metodeLabel) ?></strong>
                </p>
                <p class="mb-1">
                    Total Asli:
                    <strong><?= number_format($totalAsli, 0, ',', '.') ?></strong>
                </p>
                <p class="mb-0">
                    Total Dibayar:
                    <strong><?= number_format($totalBayar, 0, ',', '.') ?></strong>
                </p>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                Input Transaksi
            </div>
            <div class="card-body">
                <form method="post">
                    <!-- pilih customer -->
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"
                                    <?= ($selectedCust == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- tabel barang -->
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th style="width: 120px;">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            Belum ada data barang. Silakan isi master barang terlebih dahulu.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $row): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($row['nama']) ?></strong><br>
                                                <small class="text-muted">
                                                    Kode: <?= htmlspecialchars($row['kode']) ?>
                                                </small>
                                                <input type="hidden" name="product_id[]" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="product_name[]" value="<?= htmlspecialchars($p['nama']) ?>">
                                            </td>
                                            <td class="text-end">
                                                <?= number_format((int)$row['harga'], 0, ',', '.') ?>
                                                <input type="hidden" name="price[]" value="<?= $p['harga'] ?>">
                                            </td>
                                            <td>
                                                <input type="number" name="qty[]" class="form-control form-control-sm" min="0" value="0">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- metode pembayaran -->
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash"   <?= $selectedPay === 'cash' ? 'selected' : '' ?>>
                                Cash
                            </option>
                            <option value="card"   <?= $selectedPay === 'card' ? 'selected' : '' ?>>
                                Kartu Kredit (fee 2%)
                            </option>
                            <option value="ewallet" <?= $selectedPay === 'ewallet' ? 'selected' : '' ?>>
                                E-Wallet (diskon 5%)
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Transaksi
                    </button>
                    <a href="sales_report.php" class="btn btn-outline-secondary">
                        Lihat Laporan
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- JS Bootstrap dari CDN -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>
