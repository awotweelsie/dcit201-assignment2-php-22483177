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

echo "\nAverage and grades\n";
$newStudent = new StudentRecord('10000001', 'New Student');
echo "Average before any scores: {$newStudent->getAverage()}\n";
$student->addScore('MATH 223', 88.25);
echo "Average of {$student->getCourseCount()} courses: {$student->getAverage()}\n";
foreach (['MATH 223', 'DCIT 201', 'DCIT 205', 'STAT 221', 'DCIT 299'] as $code) {
    echo "$code grade: {$student->getGrade($code)}\n";
}

echo "\nTrying to break the rules\n";
try {
    $student->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Scores are protected: {$e->getMessage()}\n";
}

try {
    $student->studentId = '10000002';
} catch (Error $e) {
    echo "ID is protected: {$e->getMessage()}\n";
}
