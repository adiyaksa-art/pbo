<?php
require_once __DIR__ . '/../core/BaseModel.php';
require_once __DIR__ . '/../core/Database.php';

class Product extends BaseModel
{
    protected $kode;  // Ubah ke protected agar konsisten dengan BaseModel
    protected $nama;
    protected $jenis_hewan;
    protected $warna;
    protected $umur;
    protected $jenis_kelamin;
    protected $vaksin;
    protected $harga;
    protected $stok;

    // Constructor fleksibel dari array (untuk load dari DB)
    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                if (property_exists($this, $key)) {
                    $this->$key = $value;
                }
            }
            // Set created_at/updated_at jika ada di data
            $this->created_at = $data['created_at'] ?? date('Y-m-d H:i:s');
            $this->updated_at = $data['updated_at'] ?? date('Y-m-d H:i:s');
        }
    }

    // Constructor lama sebagai alternatif (untuk create baru)
    public static function create(string $kode, string $nama, string $jenis_hewan, string $warna, int $umur, string $jenis_kelamin, string $vaksin, float $harga, int $stok = 0): self
    {
        $product = new self();
        $product->setKode($kode);
        $product->setNama($nama);
        $product->setJenisHewan($jenis_hewan);
        $product->setWarna($warna);
        $product->setUmur($umur);
        $product->setJenisKelamin($jenis_kelamin);
        $product->setVaksin($vaksin);
        $product->setHarga($harga);
        $product->setStok($stok);
        return $product;
    }

    // Getter (tidak diubah, tapi pastikan return type benar)
    public function getKode(): string { return $this->kode ?? ''; }
    public function getNama(): string { return $this->nama ?? ''; }
    public function getJenisHewan(): string { return $this->jenis_hewan ?? ''; }
    public function getWarna(): string { return $this->warna ?? '';}
    public function getUmur(): int { return $this->umur ?? 0; }
    public function getJenisKelamin(): string { return $this->jenis_kelamin ?? ''; }
    public function getVaksin(): string { return $this->vaksin ?? ''; }
    public function getHarga(): float { return $this->harga ?? 0.0; }
    public function getStok(): int { return $this->stok ?? 0; }

    // Setter dengan validasi diperbaiki
    public function setKode(string $kode): void
    {
        if (strlen(trim($kode)) < 3) {
            throw new InvalidArgumentException("Kode terlalu pendek (minimal 3 karakter)");
        }
        $this->kode = trim($kode);
    }

    public function setNama(string $nama): void
    {
        if (strlen(trim($nama)) < 3) {
            throw new InvalidArgumentException("Nama terlalu pendek (minimal 3 karakter)");
        }
        $this->nama = trim($nama);
    }

    public function setJenisHewan(string $jenis_hewan): void
    {
        if (strlen(trim($jenis_hewan)) < 3) {
            throw new InvalidArgumentException("Jenis hewan tidak valid (minimal 3 karakter)");
        }
        $this->jenis_hewan = trim($jenis_hewan);
    }

    public function setWarna(string $warna): void
    {
        if (strlen(trim($warna)) < 3) {
            throw new InvalidArgumentException("Warna tidak ada)");
        }
        $this->nama = trim($warna);
    } 
    
    public function setUmur(int $umur): void
    {
        if ($umur < 0) {
            throw new InvalidArgumentException("Umur tidak boleh negatif");
        }
        if ($umur > 50) {
            throw new InvalidArgumentException("Umur tidak masuk akal (maksimal 50)");
        }
        $this->umur = $umur;
    }

    public function setJenisKelamin(string $jenis_kelamin): void
    {
    $valid = ['Jantan', 'Betina'];
    if (!in_array(trim($jenis_kelamin), $valid)) {
        throw new InvalidArgumentException("Jenis kelamin harus 'Jantan' atau 'Betina'");
    }
    $this->jenis_kelamin = trim($jenis_kelamin);
    }


    public function setVaksin(string $vaksin): void
    {
        $valid = ['Ya', 'Tidak'];
        if (!in_array(trim($vaksin), $valid)) {
            throw new InvalidArgumentException("Vaksin harus 'Ya' atau 'Tidak'");
        }
        $this->vaksin = trim($vaksin);
    }

    public function setHarga(float $harga): void
    {
        if ($harga < 0) {
            throw new InvalidArgumentException("Harga tidak boleh negatif");
        }
        $this->harga = $harga;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException("Stok tidak boleh negatif");
        }
        $this->stok = $stok;
    }

    // Save dengan cek unik kode dan handling timestamp
    public function save(): bool
    {
        $db = Database::getConnection();
        try {
            // Cek unik kode (kecuali untuk update diri sendiri)
            $stmt = $db->prepare("SELECT id FROM products WHERE kode = ? AND id != ?");
            $stmt->execute([$this->kode, $this->id ?? 0]);
            if ($stmt->fetch()) {
                throw new Exception("Kode produk sudah ada");
            }

            if ($this->id === null) {
                $stmt = $db->prepare("INSERT INTO products (kode, nama, jenis_hewan, warna, umur, jenis_kelamin, vaksin, harga, stok, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
                $ok = $stmt->execute([$this->kode, $this->nama, $this->jenis_hewan, $this->warna, $this->umur, $this->jenis_kelamin, $this->vaksin, $this->harga, $this->stok]);
                if ($ok) {
                    $this->id = (int) $db->lastInsertId();
                }
                return $ok;
            } else {
                $stmt = $db->prepare("UPDATE products SET kode=?, nama=?, jenis_hewan=?, warna=?, umur=?, jenis_kelamin=?, vaksin=?, harga=?, stok=?, updated_at=NOW() WHERE id=?");
                return $stmt->execute([$this->kode, $this->nama, $this->jenis_hewan, $this->umur, $this->jenis_kelamin, $this->vaksin, $this->harga, $this->stok, $this->id]);
            }
        } catch (Exception $e) {
             die("ERROR ASLI: " . $e->getMessage());
        }

    }

    // Delete dengan validasi
    public function delete(): bool
    {
        if ($this->id === null) {
            return false;
        }
        $db = Database::getConnection();
        try {
            $stmt = $db->prepare("DELETE FROM products WHERE id=?");
            return $stmt->execute([$this->id]);
        } catch (Exception $e) {
            error_log("Error deleting product: " . $e->getMessage());
            return false;
        }
    }

    // Static all() dengan sorting dan error handling
    public static function all(): array
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->query("SELECT * FROM products ORDER BY nama ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error fetching products: " . $e->getMessage());
            return [];
        }
    }

    // Method tambahan: Find by kode (untuk utility)
    public static function findByKode(string $kode): ?self
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT * FROM products WHERE kode = ?");
            $stmt->execute([$kode]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return $data ? new self($data) : null;
        } catch (Exception $e) {
            error_log("Error finding product by kode: " . $e->getMessage());
            return null;
        }
    }
}