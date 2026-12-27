<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('11012345', 'Ama Mensah');

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('MATH 122, 72.5', $record->addScore('MATH 122', 72.5));
show('STAT 112, 58', $record->addScore('STAT 112', 58));
show('CBAS 210, 105', $record->addScore('CBAS 210', 58));
show('DCIT 201, 90', $record->addScore('DCIT 201', 90));
show('dcit201, 60', $record->addScore('dcit201', 60));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'MATH 122', 'STAT 112', 'MATH 126'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
  $record->setName('  ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

echo 'Scores via public method: ' . $record->getCourseCount() . PHP_EOL;

// studentId is readonly and cannot be modified after construction.


