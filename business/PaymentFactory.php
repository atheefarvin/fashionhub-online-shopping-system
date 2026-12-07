<?php
// Factory Method Pattern: create the required payment object.
interface PaymentMethod {
    public function pay(float $amount): string;
}
class CashOnDelivery implements PaymentMethod {
    public function pay(float $amount): string {
        return "Cash on Delivery selected. Pay LKR " . number_format($amount, 2) . " when your order arrives.";
    }
}
class CardPayment implements PaymentMethod {
    public function pay(float $amount): string {
        // Demo only: no real card details are collected or charged.
        return "Demo card payment selected for LKR " . number_format($amount, 2) . ". No real payment was processed.";
    }
}
class PaymentFactory {
    public static function create(string $type): PaymentMethod {
        if ($type === "card") return new CardPayment();
        return new CashOnDelivery();
    }
}
?>