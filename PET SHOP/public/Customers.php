<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../core/Database.php';

$errors   = [];
$success  = '';
$customers = [];

// handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Data customer berhasil dihapus.";
    } catch (Throwable $e) { 
        $errors[] = "Gagal menghapus customer: " . $e->getMessage();
    }
}

// handle create (tambah customer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');

    try {
        if ($nama === '' || $telepon === '') {
            throw new RuntimeException("Nama dan nomor telepon wajib diisi.");
        }

        $customer = new Customer($nama, $telepon, $alamat);

        // kalau mau simpan alamat juga, tinggal modif model & tabel
        // untuk sekarang, kita update langsung ke DB (opsional)
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO customers (nama, telepon, alamat) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $telepon, $alamat]);

        $success = "Customer baru berhasil disimpan.";
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

// ambil semua data customer
try {
    $customers = Customer::all();
} catch (Throwable $e) {
    $errors[] = "Gagal mengambil data customer: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Customer</title>
    <!-- Bootstrap CDN -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Master Customer</h1>
            <div>
                <a href="products.php" class="btn btn-sm btn-outline-secondary">Master Barang</a>
                <a href="sales_create.php" class="btn btn-sm btn-outline-primary">Transaksi Penjualan</a>
                <a href="sales_report.php" class="btn btn-sm btn-outline-secondary">Laporan Penjualan</a>
            </div>
        </div>

        <!-- Notifikasi -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>  

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <!-- Form Tambah Customer -->
        <div class="card mb-4">
            <div class="card-header">
                Tambah Customer Baru
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Customer</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Alamat (opsional)</label>
                        <input type="text" name="alamat" class="form-control">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Simpan Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data Customer -->
        <div class="card">
            <div class="card-header">
                Daftar Customer
            </div>
            <div class="card-body">
                <?php if (empty($customers)): ?>
                    <p class="text-muted mb-0">Belum ada data customer. Silakan tambahkan customer baru.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">ID</th>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $c): ?>
                                    <tr>
                                        <td><?= (int)$c['id'] ?></td>
                                        <td><?= htmlspecialchars($c['nama']) ?></td>
                                        <td><?= htmlspecialchars($c['telepon']) ?></td>
                                        <td><?= htmlspecialchars($c['alamat'] ?? '') ?></td>
                                        <td>
                                            <a href="?delete=<?= (int)$c['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Yakin ingin menghapus customer ini?');">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JS Bootstrap -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>
