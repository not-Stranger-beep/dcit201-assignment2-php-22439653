# DCIT 201 Assigment 2
// Name: Pinto Clifford Tetteh
// Student ID: 22439653
//  Repository Link: https://github.com/not-Stranger-beep/dcit201-assignment2-php-22439653.git

Question 1: Encapsulation

### How to run

    cd q1-encapsulation
    php index.php

### Output

    Average with no scores: 0
    Add DCIT 201: Added
    Add MATH 223: Added
    Add STAT 221: Added
    Score above 100: Rejected
    Duplicate course: Rejected
    Bad course code: Rejected
    DCIT 201 score: 85
    Course count: 3
    Average: 73.67
    DCIT 201 grade: A
    MATH 223 grade: B
    STAT 221 grade: C
    UGRC 210 grade: N/A
    New name: Kofi Boateng
    Caught: Name cannot be empty
    Caught: Student ID must be exactly 8 digits
    Caught: Cannot access private property StudentRecord::$scores
    Caught: Cannot modify readonly property StudentRecord::$studentId

### private and readonly

private controls who can use a property: only code inside the class.
readonly controls changes: the value is set once and never changed.

$studentId is public and readonly so other code can read it but cannot
change it. $scores is private because scores change as courses are
added, and every change must go through addScore(), which checks it.

## AI tool statement
During this assignment, I used Claude as a learning aid to break down the concepts behind the problem. After writing the code on my own, I used it to check my work and point out errors or improvements. I made the final edits, tested the program, and understand the submitted code.