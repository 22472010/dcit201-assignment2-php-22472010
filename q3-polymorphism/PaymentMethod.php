<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 3: Polymorphism (PaymentMethod Interface)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}