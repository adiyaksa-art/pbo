<?php
// Logika tetap sama (tidak berubah)
declare(strict_types=1);
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../core/Database.php';

$totalProducts  = 0; $totalCustomers = 0; $totalSales = 0;
try {
    $db = Database::getConnection();
    // Query tetap sama sesuai logika Anda
    foreach(['products' => &$totalProducts, 'customers' => &$totalCustomers, 'sales' => &$totalSales] as $table => &$var) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $stmt = $db->query("SELECT COUNT(*) AS jml FROM $table");
            $var = (int) $stmt->fetch()['jml'];
        }
    }
} catch (Throwable $e) { error_log($e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop Pro | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --accent-color: #6366f1;
            --bg-light: #f4f7fe;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-light);
            overflow-x: hidden;
        }
        /* Sidebar Design */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1.5rem;
            z-index: 1000;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2.5rem;
            min-height: 100vh;
        }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            color: #64748b;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: 0.3s;
            font-weight: 500;
        }
        .nav-link i { width: 25px; font-size: 1.1rem; margin-right: 10px; }
        .nav-link:hover, .nav-link.active {
            background: #f1f5f9;
            color: var(--accent-color);
        }
        .nav-link.active {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-color);
        }
        /* Top Greeting Card */
        .welcome-banner {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 24px;
            padding: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 2.5rem;
        }
        .welcome-banner img {
            position: absolute;
            right: 0; bottom: 0;
            height: 120%; opacity: 0.2;
        }
        /* Fancy Metric Cards */
        .metric-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            border: 1px solid rgba(0,0,0,0.02);
        }
        .icon-box {
            width: 60px; height: 60px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .bg-indigo { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
        .bg-emerald { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .bg-amber { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        
        .table-card {
            background: white; border-radius: 24px; padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="d-flex align-items-center mb-5 px-2">
        <div class="bg-primary p-2 rounded-3 me-3 text-white">
            <i class="fas fa-paw fa-lg"></i>
        </div>
        <h4 class="mb-0 fw-bold tracking-tight">PetShop<span class="text-primary">Pro</span></h4>
    </div>

    <nav>
        <p class="text-uppercase text-muted small fw-bold mb-3 px-2">Main Menu</p>
        <a href="index.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="products.php" class="nav-link"><i class="fas fa-dog"></i> Data Hewan</a>
        <a href="customers.php" class="nav-link"><i class="fas fa-user-friends"></i> Customers</a>
        
        <p class="text-uppercase text-muted small fw-bold mt-4 mb-3 px-2">Finance</p>
        <a href="sales_create.php" class="nav-link"><i class="fas fa-plus-circle"></i> Transaksi Baru</a>
        <a href="sales_report.php" class="nav-link"><i class="fas fa-chart-pie"></i> Laporan</a>
    </nav>

    <div class="mt-auto pt-5">
        <div class="p-3 bg-light rounded-4">
            <p class="small text-muted mb-0">Logged as:</p>
            <p class="fw-bold mb-0">Administrator</p>
        </div>
    </div>
</div>

<div class="main-content">
    
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="display-5 fw-bold mb-2">Hello, Manager! 👋</h1>
                <p class="opacity-75 fs-5">Pantau pertumbuhan bisnis pet shop Anda hari ini melalui satu dashboard terintegrasi.</p>
                <div class="mt-4">
                    <span class="badge bg-white text-dark py-2 px-3 rounded-pill me-2">Ver 2.5 Active</span>
                    <span class="badge bg-soft-light py-2 px-3 rounded-pill border border-white">System Online</span>
                </div>
            </div>
        </div>
        <i class="fas fa-cat fa-10x position-absolute" style="right: 50px; bottom: -20px; color: rgba(255,255,255,0.1)"></i>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="metric-card shadow-sm">
                <div class="icon-box bg-indigo"><i class="fas fa-box"></i></div>
                <div>
                    <p class="text-muted small mb-0">Inventori Produk</p>
                    <h3 class="fw-bold mb-0"><?= $totalProducts ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card shadow-sm">
                <div class="icon-box bg-emerald"><i class="fas fa-user-tag"></i></div>
                <div>
                    <p class="text-muted small mb-0">Customer Aktif</p>
                    <h3 class="fw-bold mb-0"><?= $totalCustomers ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card shadow-sm">
                <div class="icon-box bg-amber"><i class="fas fa-file-invoice-dollar"></i></div>
                <div>
                    <p class="text-muted small mb-0">Total Transaksi</p>
                    <h3 class="fw-bold mb-0"><?= $totalSales ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="table-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Akses Cepat</h4>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-4 border rounded-4 hover-shadow transition" style="cursor: pointer;" onclick="location.href='sales_create.php'">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-plus-circle text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Buat Transaksi</h6>
                                    <p class="small text-muted mb-0">Input penjualan baru</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 border rounded-4 hover-shadow transition" style="cursor: pointer;" onclick="location.href='products.php'">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-dog text-success fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Tambah Stok</h6>
                                    <p class="small text-muted mb-0">Update data hewan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-card h-100" style="background: #1e293b; color: white;">
                <h5 class="fw-bold mb-3">Sistem Info</h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-center">
                        <div class="p-2 bg-secondary rounded-circle me-3"></div>
                        <small>PHP Native OOP 8.2</small>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="p-2 bg-success rounded-circle me-3"></div>
                        <small>Database Connected</small>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="p-2 bg-info rounded-circle me-3"></div>
                        <small>UI: Bootstrap 5.3 + FontAwesome</small>
                    </li>
                </ul>
                <hr class="opacity-25">
                <p class="small opacity-50 italic">"Gunakan dashboard ini untuk memantau inventaris dan efisiensi penjualan."</p>
            </div>
        </div>
    </div>

    <footer class="mt-5 text-muted small px-2">
        &copy; 2024 PetShop Management System. All Rights Reserved.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>