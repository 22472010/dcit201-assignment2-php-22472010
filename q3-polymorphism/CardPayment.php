<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 3: Polymorphism (CardPayment Class)

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $digits = preg_replace('/\D/', '', $this->cardNumber) ?? '';
        $last4 = substr($digits, -4);
        return "Card Payment (**** {$last4})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}