<?php
class SaleItem {
    private  $product_id;
    private  $product_name;
    private  $price;
    private  $qty;

    public function __construct(int $product_id, string $product_name, float $price, int $qty) {
        $this->product_id = $product_id;
        $this->product_name = $product_name;
        $this->price = $price;
        $this->qty = $qty;
    }

    public function getSubtotal(): float {
        return $this->price * $this->qty;
    }

    public function toArray(): array {
        return [
            'product_id'   => $this->product_id,
            'product_name' => $this->product_name,
            'price'        => $this->price,
            'qty'          => $this->qty,
            'subtotal'     => $this->getSubtotal(),
        ];
    }
}

?>
