<?php
declare(strict_types=1);

// Require untuk Database (sudah ada)
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../core/Database.php';

$totalProducts  = 0;
$totalCustomers = 0;
$totalSales     = 0;

try {
    $db = Database::getConnection();

    // Koreksi: Tambah pengecekan tabel sebelum query
    $stmt = $db->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        $stmt = $db->query("SELECT COUNT(*) AS jml FROM products");
        $totalProducts = (int) $stmt->fetch()['jml'];
    }

    $stmt = $db->query("SHOW TABLES LIKE 'customers'");
    if ($stmt->rowCount() > 0) {
        $stmt = $db->query("SELECT COUNT(*) AS jml FROM customers");
        $totalCustomers = (int) $stmt->fetch()['jml'];
    }

    $stmt = $db->query("SHOW TABLES LIKE 'sales'");
    if ($stmt->rowCount() > 0) {
        $stmt = $db->query("SELECT COUNT(*) AS jml FROM sales");
        $totalSales = (int) $stmt->fetch()['jml'];
    }

    // Alternatif OOP: Gunakan Product::all() untuk total produk (uncomment jika mau lebih OOP)
    // $totalProducts = count(Product::all());

} catch (Throwable $e) {
    // Dashboard tetap tampil walau error
    error_log("Error di index.php: " . $e->getMessage());  // Koreksi: Tambah logging untuk debug
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pet Shop Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background-color: #f7fafc;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #2f855a, #38a169);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .dashboard-title {
            font-weight: 600;
        }

        .card {
            border-radius: 16px;
            transition: 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        }

        .stat-label {
            font-size: 0.85rem;
            color: #718096;
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: bold;
            color: #2f855a;
        }

        .btn-primary {
            background-color: #2f855a;
            border-color: #2f855a;
        }

        .btn-primary:hover {
            background-color: #276749;
        }

        .btn-success {
            background-color: #38a169;
            border-color: #38a169;
        }

        footer {
            font-size: 0.8rem;
            color: #718096;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🐾 PET SHOP MANAGEMENT</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="h3 dashboard-title">Dashboard Pet Shop</h1>
        <p class="text-muted mb-0">
            Sistem manajemen penjualan dan data hewan berbasis PHP OOP
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Total Hewan / Produk</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalProducts) ?></div>  <!-- Koreksi: Tambah htmlspecialchars untuk keamanan -->
                    <a href="products.php" class="text-success small text-decoration-none">
                        Kelola data hewan →
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Total Customer</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalCustomers) ?></div>
                    <a href="customers.php" class="text-success small text-decoration-none">
                        Kelola customer →
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalSales) ?></div>
                    <a href="sales_report.php" class="text-success small text-decoration-none">
                        Lihat laporan →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU UTAMA -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5>🐶 Master Hewan</h5>
                    <p class="text-muted small flex-grow-1">
                        Kelola data hewan: kode, jenis hewan, warna, umur, jenis kelamin, vaksin, harga, dan stok.
                    </p>
                    <a href="products.php" class="btn btn-primary btn-sm">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5>👤 Master Customer</h5>
                    <p class="text-muted small flex-grow-1">
                        Kelola data pelanggan pet shop.
                    </p>
                    <a href="customers.php" class="btn btn-primary btn-sm">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5>💳 Transaksi</h5>
                    <p class="text-muted small flex-grow-1">
                        Proses transaksi penjualan hewan.
                    </p>
                    <a href="sales_create.php" class="btn btn-success btn-sm">
                        Buat Transaksi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5>📊 Laporan</h5>
                    <p class="text-muted small flex-grow-1">
                        Laporan transaksi berdasarkan tanggal.
                    </p>
                    <a href="sales_report.php" class="btn btn-outline-secondary btn-sm">
                        Lihat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <!-- FOOTER -->
    <footer>
        Modul Praktikum PBO – Implementasi OOP (Class, Enkapsulasi, Inheritance, Polimorfisme)  
        dalam aplikasi **Pet Shop berbasis PHP Native**
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>