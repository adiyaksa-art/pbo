<?php

require_once __DIR__ . '/../core/BaseModel.php';
require_once __DIR__ . '/../core/Database.php';

class Customer extends BaseModel {
    private $nama;
    private $telepon;
    private $alamat;

    public function __construct(string $nama, string $telepon, string $alamat) {
        $this->setNama($nama);
        $this->setTelepon($telepon);
        $this->setAlamat($alamat);
    }

    public function getNama(): string { return $this->nama; }
    public function getTelepon(): string { return $this->telepon; }
    public function getAlamat(): string { return $this->alamat; }


    public function setNama(string $nama): void {
        if (strlen($nama) < 3) throw new InvalidArgumentException("Nama customer terlalu pendek");
        $this->nama = $nama;
    }

    public function setTelepon(string $telepon): void {
        if (!preg_match('/^\\+?\\d{8,15}$/', $telepon)) {
            throw new InvalidArgumentException("Nomor telepon tidak valid");
        }
        $this->telepon = $telepon;
    }

    public function setAlamat(string $alamat): void {
        if (strlen($alamat) < 3) throw new InvalidArgumentException(" Alamat customer tidak valid");
        $this->alamat = $alamat;
    }

    public function save(): bool {
        $db = Database::getConnection();
        if ($this->id === null) {
            $stmt = $db->prepare("INSERT INTO customers (nama, telepon, alamat) VALUES (?, ?, ?)");
            $ok = $stmt->execute([$this->nama, $this->telepon, $this->alamat]);
            if ($ok) $this->id = (int)$db->lastInsertId();
            return $ok;
        } else {
            $stmt = $db->prepare("UPDATE customers SET nama=?, telepon=?, alamat=? WHERE id=?");
            return $stmt->execute([$this->nama, $this->telepon, $this->alamat, $this->id]);
        }
    }

    public function delete(): bool {
        if ($this->id === null) return false;
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM customers WHERE id=?");
        return $stmt->execute([$this->id]);
    }

    public static function all(): array {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM customers ORDER BY nama");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
