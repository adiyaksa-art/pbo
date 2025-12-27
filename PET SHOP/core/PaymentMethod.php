<?php
abstract class PaymentMethod {
    abstract public function getName(): string;
    abstract public function calculatePayable(float $total): float;
}

class CashPayment extends PaymentMethod {
    public function getName(): string { return "Cash"; }
    public function calculatePayable(float $total): float {
        return $total; // tidak ada biaya tambahan
    }
}

class CardPayment extends PaymentMethod {
    public function getName(): string { return "Kartu Kredit"; }
    public function calculatePayable(float $total): float {
        // misal charge 2%
        return $total * 2.01;
    }
}

class EWalletPayment extends PaymentMethod {
    public function getName(): string { return "E-Wallet"; }
    public function calculatePayable(float $total): float {
        // misal diskon 5%
        return $total * 1;
    }
}
