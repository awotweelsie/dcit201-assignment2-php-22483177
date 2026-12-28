<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 1: Encapsulation - test program

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22483177', ' Elsie Awotwe ');
echo "Record created for {$student->getName()}, ID {$student->studentId}\n";

try {
    new StudentRecord('2248A177', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo "Invalid ID: {$e->getMessage()}\n";
}

try {
    $student->setName('');
} catch (InvalidArgumentException $e) {
    echo "Invalid name: {$e->getMessage()}\n";
}

$attempts = [
    ['DCIT 201', 78.0],
    ['DCIT 205', 64.5],
    ['STAT 221', 51.0],
    ['DCIT 207', 101.0],
    ['DCIT 201', 95.0],
    ['DCIT-209', 70.0],
];

echo "\nAdding scores\n";
foreach ($attempts as [$code, $score]) {
    $result = $student->addScore($code, $score) ? 'saved' : 'refused';
    echo "$code | $score | $result\n";
}
echo "Courses saved: {$student->getCourseCount()}\n";
echo "DCIT 205 score: {$student->getScore('DCIT 205')}\n";
