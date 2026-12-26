<?php
declare(strict_types=1);
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 1 SOLUTION
require_once "StudentRecord.php";

try {
    $student = new StudentRecord("22460988", "Blessing Scott");

    echo "===============STUDENT ACADEMIC RECORD=================". "\n";
    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() ."\n" ;

    echo "=============ADDING STUDENT SCORES=============". "\n";
    var_dump($student->addScore("DCIT 201", 85)) . "\n";
    var_dump($student->addScore("DCIT 203", 88)). "\n";
    var_dump($student->addScore("DCIT 207", 90)). "\n";
    var_dump($student->addScore("DCIT 211", 79)). "\n";


    echo "=============TESTING INVALID SCORE===========". "\n";
    var_dump($student->addScore("DCIT 209", 120)). "\n";

    echo "=============COURSE RESULTS=============". "\n";
    $courses = ["DCIT 201", "DCIT 203", "DCIT 207", "DCIT 211"];

    foreach ($courses as $course){
        echo "Course: " . $course . "\n";
        echo "Score: " . $student->getScore($course) . "\n";
        echo "Grade: " . $student->getGrade($course) . "\n";
    }

    echo "Total Courses: " . $student->getCourseCount() . "\n";
    echo "Average Score: " . $student->getAverage() . "\n";
}
catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}





