<?php

/**
 * Adjei Degraft - 22475837
 * Question 1: Encapsulation (Student Academic Record)
 */

declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22475837', 'Adjei Degraft');

echo "Student: {$student->getName()} ({$student->studentId})\n\n";

var_dump($student->addScore('DCIT 201', 85.0));   // true
var_dump($student->addScore('DCIT 202', 72.5));   // true
var_dump($student->addScore('DCIT 203', 150.0));  // false - above 100
var_dump($student->addScore('DCIT 201', 90.0));   // false - duplicate
var_dump($student->addScore('dcit204', 60.0));    // false - bad format

echo "\nCourse count: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n\n";

echo "Grade for DCIT 201: {$student->getGrade('DCIT 201')}\n";
echo "Grade for DCIT 202: {$student->getGrade('DCIT 202')}\n";
echo "Grade for DCIT 999 (not added): {$student->getGrade('DCIT 999')}\n\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    echo $student->scores;
} catch (\Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $student->studentId = '99999999';
} catch (\Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}