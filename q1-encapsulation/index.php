<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 1

require_once "StudentRecord.php";

$student = new StudentRecord("22439653", "Ama Mensah");
echo "Average with no scores: " . $student->getAverage() . "\n";

if ($student->addScore("DCIT 201", 85)) {
    echo "Add DCIT 201: Added\n";
} else {
    echo "Add DCIT 201: Rejected\n";
}
if ($student->addScore("MATH 223", 72)) {
    echo "Add MATH 223: Added\n";
} else {
    echo "Add MATH 223: Rejected\n";
}
if ($student->addScore("STAT 221", 64)) {
    echo "Add STAT 221: Added\n";
} else {
    echo "Add STAT 221: Rejected\n";
}
if ($student->addScore("DCIT 203", 105)) {
    echo "Score above 100: Added\n";
} else {
    echo "Score above 100: Rejected\n";
}
if ($student->addScore("DCIT 201", 90)) {
    echo "Duplicate course: Added\n";
} else {
    echo "Duplicate course: Rejected\n";
}
if ($student->addScore("dcit201", 50)) {
    echo "Bad course code: Added\n";
} else {
    echo "Bad course code: Rejected\n";
}

echo "DCIT 201 score: " . $student->getScore("DCIT 201") . "\n";
echo "Course count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "DCIT 201 grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223 grade: " . $student->getGrade("MATH 223") . "\n";
echo "STAT 221 grade: " . $student->getGrade("STAT 221") . "\n";
echo "UGRC 210 grade: " . $student->getGrade("UGRC 210") . "\n";

$student->setName("  Kofi Boateng  ");
echo "New name: " . $student->getName() . "\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    $bad = new StudentRecord("123", "Yaw Owusu");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}