<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 4: Abstraction (Exportable Interface)

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}