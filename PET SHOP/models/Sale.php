<?php

require_once __DIR__ . '/../core/BaseModel.php';
require_once __DIR__ . '/SaleItem.php';
require_once __DIR__ . '/../core/Database.php';

class Sale extends BaseModel {
    private  $customer_id;
    private  $tanggal;
    private array $items = [];

    public function __construct(int $customer_id, string $tanggal) {
        $this->customer_id = $customer_id;
        $this->tanggal = $tanggal;
    }

    public function addItem(SaleItem $item): void {
        $this->items[] = $item;
    }

    public function getTotal(): float {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }

    public function save(): bool {
        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            if ($this->id === null) {
                $stmt = $db->prepare("INSERT INTO sales (customer_id, tanggal, total) VALUES (?, ?, ?)");
                $stmt->execute([$this->customer_id, $this->tanggal, $this->getTotal()]);
                $this->id = (int)$db->lastInsertId();

                $stmtItem = $db->prepare("
                    INSERT INTO sale_items (sale_id, product_id, product_name, price, qty, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                foreach ($this->items as $item) {
                    $data = $item->toArray();
                    $stmtItem->execute([
                        $this->id,
                        $data['product_id'],
                        $data['product_name'],
                        $data['price'],
                        $data['qty'],
                        $data['subtotal'],
                    ]);
                }
            }
            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function delete(): bool {
        // optional implementation
        return false;
    }

    public static function reportByDate(string $date_from, string $date_to): array {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT s.id, s.tanggal, c.nama as customer_name, s.total
            FROM sales s
            JOIN customers c ON c.id = s.customer_id
            WHERE s.tanggal BETWEEN ? AND ?
            ORDER BY s.tanggal DESC
        ");
        $stmt->execute([$date_from, $date_to]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
