<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Product.php';

$errors   = [];
$success  = '';
$products = [];
$editProduct = null;  // Untuk edit

/* ======================
   HAPUS DATA
====================== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Data hewan berhasil dihapus.";
    } catch (Throwable $e) {
        $errors[] = "Gagal menghapus data hewan: " . $e->getMessage();
    }
}

/* ======================
   EDIT DATA (Load untuk modal)
====================== */
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    try {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$editProduct) {
            $errors[] = "Data hewan tidak ditemukan.";
        }
    } catch (Throwable $e) {
        $errors[] = "Gagal memuat data edit: " . $e->getMessage();
    }
}

/* ======================
   TAMBAH/EDIT DATA
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id            = (int) ($_POST['id'] ?? 0);  // Untuk edit
        $kode          = trim($_POST['kode'] ?? '');
        $nama          = trim($_POST['nama'] ?? '');
        $jenis_hewan   = trim($_POST['jenis_hewan'] ?? '');
        $warna         = trim($_POST['warna']??'');
        $umur          = (int) ($_POST['umur'] ?? 0);
        $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
        $vaksin        = trim($_POST['vaksin'] ?? '');
        $harga         = (float) ($_POST['harga'] ?? 0);
        $stok          = (int) ($_POST['stok'] ?? 0);

        // Koreksi: Validasi lebih ketat
        if (empty($kode) || empty($nama) || empty($jenis_hewan) ||empty($warna) || empty($jenis_kelamin)) {
            throw new RuntimeException("Kode, Nama, Jenis Hewan, Warna dan Jenis Kelamin wajib diisi.");
        }
        if ($harga < 0 || $stok < 0 || $umur < 0) {
            throw new RuntimeException("Harga, Stok, dan Umur tidak boleh negatif.");
        }

        // Koreksi: Gunakan Product::create() untuk konsistensi
        $product = Product::create($kode, $nama, $jenis_hewan, $warna, $umur, $jenis_kelamin, $vaksin, $harga, $stok);
        if ($id > 0) {
            // Untuk edit, set id dan update
          if ($id > 0) {
    $product->setId($id);
}
  // Jika ada
        }

        if ($product->save()) {
            $success = $id > 0 ? "Data hewan berhasil diperbarui." : "Data hewan baru berhasil disimpan.";
            $editProduct = null;  // Reset edit
        } else {
            throw new RuntimeException("Gagal menyimpan data.");
        }

    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

/* ======================
   AMBIL DATA
====================== */
try {
    $products = Product::all();
} catch (Throwable $e) {
    $errors[] = "Gagal mengambil data hewan: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pet Shop - Master Hewan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">

<h1 class="h3 mb-3">🐾 Master Hewan – Pet Shop</h1>

<?php if ($errors): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- FORM TAMBAH/EDIT -->
<div class="card mb-4">
<div class="card-header"><?= $editProduct ? 'Edit Hewan' : 'Tambah Hewan' ?></div>
<div class="card-body">
<form method="post" class="row g-3">
    <input type="hidden" name="id" value="<?= $editProduct['id'] ?? '' ?>">
    <input type="hidden" name="created_at" value="<?= $editProduct['created_at'] ?? '' ?>">

    <div class="col-md-2">
        <label class="form-label">Kode</label>
        <input name="kode" class="form-control" value="<?= htmlspecialchars($editProduct['kode'] ?? '') ?>" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" value="<?= htmlspecialchars($editProduct['nama'] ?? '') ?>" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Jenis Hewan</label>
        <input name="jenis_hewan" class="form-control" value="<?= htmlspecialchars($editProduct['jenis hewan'] ?? '') ?>" required>
    </div>

    <div class="col-md-2">
        <label class="form-label">Warna</label>
        <input name="jenis_hewan" class="form-control" value="<?= htmlspecialchars($editProduct['warna'] ?? '') ?>" required>
    </div>

    <div class="col-md-1">
        <label class="form-label">Umur</label>
        <input type="number" name="umur" class="form-control" value="<?= htmlspecialchars((string) ($editProduct['umur'] ?? 0)) ?>" min="0">
    </div>

    <div class="col-md-2">
        <label>Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="Jantan">Jantan</option>
            <option value="Betina">Betina</option>
        </select>
    </div>

    <div class="col-md-2">
        <label>Vaksin</label>
        <select name="vaksin" class="form-select" required>
            <option value="Ya">Ya</option>
            <option value="Tidak">Tidak</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars((string) ($editProduct['harga'] ?? 0)) ?>" min="0" step="0.01">
    </div>

    <div class="col-md-1">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="<?= htmlspecialchars((string) ($editProduct['stok'] ?? 0)) ?>" min="0">
    </div>

    <div class="col-12">
        <button class="btn btn-primary"><?= $editProduct ? 'Perbarui' : 'Simpan' ?></button>
        <?php if ($editProduct): ?>
            <a href="products.php" class="btn btn-secondary">Batal Edit</a>
        <?php endif; ?>
    </div>

</form>
</div>
</div>

<!-- TABEL -->
<div class="card">
<div class="card-header">Daftar Hewan</div>
<div class="card-body table-responsive">

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th><th>Kode</th><th>Nama</th><th>Jenis</th>
    <th>Umur</th><th>Kelamin</th><th>Vaksin</th>
    <th class="text-end">Harga</th><th class="text-end">Stok</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php foreach ($products as $p): ?>
<tr>
<td><?= htmlspecialchars((string) $p['id']) ?></td>
<td><?= htmlspecialchars($p['kode']) ?></td>
<td><?= htmlspecialchars($p['nama']) ?></td>
<td><?= htmlspecialchars($p['jenis_hewan']) ?></td>
<td><?= htmlspecialchars($p['warna']) ?></td>
<td><?= htmlspecialchars((string) $p['umur']) ?></td>
<td><?= htmlspecialchars($p['jenis_kelamin']) ?></td>
<td><?= htmlspecialchars($p['vaksin']) ?></td>
<td class="text-end"><?= number_format((float) $p['harga']) ?></td>
<td class="text-end"><?= htmlspecialchars((string) $p['stok']) ?></td>
<td>
<a href="?edit=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
   onclick="return confirm('Hapus data ini?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>