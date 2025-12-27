<?php
declare(strict_types=1);

// Logika tetap sama (tidak berubah)
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../core/Database.php';

$totalProducts  = 0;
$totalCustomers = 0;
$totalSales     = 0;

try {
    $db = Database::getConnection();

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

} catch (Throwable $e) {
    error_log("Error di index.php: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Shop Modern Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #10b981;
            --primary-dark: #059669;
            --bg-body: #f8fafc;
            --text-dark: #1e293b;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        /* Navbar Style */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            color: var(--primary-dark) !important;
            font-weight: 700;
            font-size: 1.25rem;
        }

        /* Card Customization */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Stat Cards */
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .bg-soft-green { background-color: #d1fae5; color: #065f46; }
        .bg-soft-blue { background-color: #dbeafe; color: #1e40af; }
        .bg-soft-orange { background-color: #ffedd5; color: #9a3412; }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .stat-label {
            color: #64748b;
            font-weight: 500;
            font-size: 0.9rem;
        }

        /* Menu Action Cards */
        .menu-card {
            padding: 1.5rem;
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .btn-action {
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            color: white;
        }

        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .section-title::after {
            content: "";
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        footer {
            margin-top: 5rem;
            padding: 2rem 0;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

<nav class="navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-paw me-2"></i>PETSHOP PRO
        </a>
        <div class="d-flex align-items-center">
            <span class="badge bg-soft-green px-3 py-2 text-dark">Admin Mode</span>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h1 class="display-6 fw-bold mb-2">Dashboard Utama</h1>
            <p class="text-muted fs-5">Selamat datang kembali! Berikut ringkasan performa Pet Shop Anda hari ini.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="sales_create.php" class="btn btn-primary-custom btn-action shadow-sm">
                <i class="fas fa-plus me-2"></i>Transaksi Baru
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-body">
                    <div class="stat-icon bg-soft-green">
                        <i class="fas fa-dog"></i>
                    </div>
                    <div class="stat-label">Total Produk/Hewan</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalProducts) ?></div>
                    <a href="products.php" class="text-success mt-2 d-inline-block text-decoration-none small fw-bold">
                        Detail Katalog <i class="fas fa-arrow-right ms-1" style="font-size: 0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-body">
                    <div class="stat-icon bg-soft-blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-label">Customer Terdaftar</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalCustomers) ?></div>
                    <a href="customers.php" class="text-primary mt-2 d-inline-block text-decoration-none small fw-bold">
                        Lihat Member <i class="fas fa-arrow-right ms-1" style="font-size: 0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-body">
                    <div class="stat-icon bg-soft-orange">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-number"><?= htmlspecialchars((string) $totalSales) ?></div>
                    <a href="sales_report.php" class="text-warning mt-2 d-inline-block text-decoration-none small fw-bold">
                        Laporan Penjualan <i class="fas fa-arrow-right ms-1" style="font-size: 0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <h3 class="section-title">Manajemen Sistem</h3>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card menu-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-box-open text-success me-2"></i>Produk</h5>
                <p class="text-muted small mb-4">Kelola inventaris hewan, stok, status vaksinasi, dan harga jual secara realtime.</p>
                <a href="products.php" class="btn btn-outline-dark btn-action mt-auto">Buka Inventori</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card menu-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-user-friends text-primary me-2"></i>Customer</h5>
                <p class="text-muted small mb-4">Database pelanggan tetap untuk mempermudah tracking riwayat belanja mereka.</p>
                <a href="customers.php" class="btn btn-outline-dark btn-action mt-auto">Buka Customer</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card menu-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h5 class="fw-bold mb-3 text-white"><i class="fas fa-cash-register me-2"></i>Kasir</h5>
                <p class="text-white opacity-75 small mb-4">Input transaksi penjualan hewan dengan cepat dan integrasi otomatis ke stok.</p>
                <a href="sales_create.php" class="btn btn-light btn-action mt-auto">Mulai Jual</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card menu-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-line text-danger me-2"></i>Laporan</h5>
                <p class="text-muted small mb-4">Analisa pendapatan pet shop berdasarkan periode harian atau bulanan.</p>
                <a href="sales_report.php" class="btn btn-outline-dark btn-action mt-auto">Lihat Laporan</a>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <p class="mb-1 fw-semibold">Pet Shop Management System v2.0</p>
        <p class="text-muted small">Implementasi PBO: Enkapsulasi & Polimorfisme dalam PHP Native</p>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>