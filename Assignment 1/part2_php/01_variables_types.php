<?php
// Script 01: Variables, Constants, and Data Types
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '01_variables_types.php',
    '01. Variables, Constants & Data Types',
    'Demonstrates PHP scalar types, constants, arrays, null values, and var_dump().',
    function (): void {
        $studentName = "Alice";
        $age = 21;
        $gpa = 3.85;
        $isEnrolled = true;
        $courses = ["HTML5", "PHP", "MySQL"];
        $emptyValue = null;

        define("COURSE_CODE", "WEB-101");

        echo "Course: " . COURSE_CODE . "\n";
        echo "Name: $studentName (type: " . gettype($studentName) . ")\n";
        echo "Age: $age (type: " . gettype($age) . ")\n";
        echo "GPA: $gpa (type: " . gettype($gpa) . ")\n";
        echo "Enrolled: " . ($isEnrolled ? "true" : "false") . " (type: " . gettype($isEnrolled) . ")\n";
        echo "Empty: " . gettype($emptyValue) . "\n\n";
        echo "var_dump(\$courses):\n";
        var_dump($courses);
    },
    null,
    '02_operators_expressions.php'
);
