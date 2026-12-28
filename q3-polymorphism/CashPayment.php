<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 3: Polymorphism (CashPayment Class)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}