<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 4: Abstraction (Timestampable Trait)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}