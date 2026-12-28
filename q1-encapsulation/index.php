<?php
// Afrane Osborn | 22483938 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22483938', '  Afrane Osborn  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

echo "Add DCIT 201 (85): " . ($record->addScore('DCIT 201', 85) ? 'true' : 'false') . "\n";
echo "Add MATH 223 (76): " . ($record->addScore('MATH 223', 76) ? 'true' : 'false') . "\n";
echo "Add STAT 221 (62): " . ($record->addScore('STAT 221', 62) ? 'true' : 'false') . "\n";
echo "Add >100 (105): " . ($record->addScore('ECON 201', 105) ? 'true' : 'false') . "\n";
echo "Duplicate DCIT 201: " . ($record->addScore('DCIT 201', 90) ? 'true' : 'false') . "\n";
echo "Bad format (dcit201): " . ($record->addScore('dcit201', 80) ? 'true' : 'false') . "\n";

echo "Courses: {$record->getCourseCount()} | Average: {$record->getAverage()}\n";
echo "DCIT 201 Grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 223 Grade: {$record->getGrade('MATH 223')}\n";
echo "STAT 221 Grade: {$record->getGrade('STAT 221')}\n";
echo "ECON 201 Grade: {$record->getGrade('ECON 201')}\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    $record->scores = [];
} catch (Throwable $e) {
    echo "Private \$scores blocked: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId blocked: {$e->getMessage()}\n";
}