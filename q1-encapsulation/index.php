<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 1: Encapsulation (Test Program)

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22472010', '  Boahene Gad  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n\n";

echo "--- Adding Valid Scores ---\n";
var_dump($record->addScore('DCIT 201', 84.5));
var_dump($record->addScore('DCIT 203', 76.0));
var_dump($record->addScore('STAT 221', 62.0));

echo "\n--- Testing Invalid Score Additions ---\n";
echo "Score above 100 (DCIT 205, 105): ";
var_dump($record->addScore('DCIT 205', 105));

echo "Duplicate course (DCIT 201, 90): ";
var_dump($record->addScore('DCIT 201', 90));

echo "Badly formatted course code (dcit201, 80): ";
var_dump($record->addScore('dcit201', 80));

echo "\n--- Summary & Grades ---\n";
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . "\n";
echo "DCIT 203 grade: " . $record->getGrade('DCIT 203') . "\n";
echo "STAT 221 grade: " . $record->getGrade('STAT 221') . "\n";
echo "MATH 223 grade (not added): " . $record->getGrade('MATH 223') . "\n";

echo "\n--- Testing Exceptions & Protection ---\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Direct \$scores access blocked: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Modifying \$studentId blocked: " . $e->getMessage() . "\n";
}