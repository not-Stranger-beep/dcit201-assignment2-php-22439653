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

## Question 2 : Inheritance 
Run with: php q2-inheritance/index.php

## Output

Milk 1L (FD-001) - GHS 25.00, Expiry: 2025-05-10
Food 1 expired? Yes

Jasmine Rice 5kg (FD-002) - GHS 120.00, Expiry: 2027-08-20
Food 2 expired? No

Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months

iPhone 13 (SP-001) - GHS 6,500.00, Warranty: 24 months, Storage: 128 GB

After 10% discount:
iPhone 13 (SP-001) - GHS 5,850.00, Warranty: 24 months, Storage: 128 GB

Is phone a Product? Yes
Direct parent of SmartPhone: ElectronicItem
Direct parent of ElectronicItem: Product

## Question 2: Inheritance (Campus Shop Products)

Run with: `php q2-inheritance/index.php`

### Output

    Milk 1L (FD-001) - GHS 25.00, Expiry: 2025-05-10
    Food 1 expired? Yes

    Jasmine Rice 5kg (FD-002) - GHS 120.00, Expiry: 2027-08-20
    Food 2 expired? No

    Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months

    iPhone 13 (SP-001) - GHS 6,500.00, Warranty: 24 months, Storage: 128 GB

    After 10% discount:
    iPhone 13 (SP-001) - GHS 5,850.00, Warranty: 24 months, Storage: 128 GB

    Is phone a Product? Yes
    Direct parent of SmartPhone: ElectronicItem
    Direct parent of ElectronicItem: Product

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected` in `Product`, so `Product` and all its child classes can use it. `SmartPhone` is a grandchild of `Product` (through `ElectronicItem`), so it can use `$this->name`.

`$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` can still read it by calling `getSku()`.

### Overriding getSku() in FoodItem

I added a `getSku()` method to `FoodItem` and got this error:

    PHP Fatal error:  Cannot override final method Product::getSku() in /home/stranger/dcit201-assignment2-php-22439653/q2-inheritance/FoodItem.php on line 20

This happened because `getSku()` is marked `final` in `Product`. A `final` method cannot be overridden by any child class, so PHP stopped the program. I removed the method from `FoodItem` to fix it.

## Question 3: Polymorphism (Checkout Payment Methods)

Run with: `php q3-polymorphism/index.php`

### Output

    Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
    Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
    Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
    Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
    Total fees: GHS 10.50
    Rejected: Invalid phone number: 12345

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and each class answers in its own way. So the result changes while the code of `checkout()` stays the same.

### Adding a gift voucher

I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`. I would then require it and use it in `index.php`. I would not need to change `checkout()`, the interface or the other payment classes.


## Question 4: Abstraction (Report Exporters)

Run with: `php q4-abstraction/index.php`

### Output

    Name,ID,Score
    Ama,1001,85
    Kofi,1002,72
    Esi,1003,90

    Records: 3
    Generated on 2026-12-28

    # Lab Scores

    | Name | ID | Score |
    | --- | --- | --- |
    | Ama | 1001 | 85 |
    | Kofi | 1002 | 72 |
    | Esi | 1003 | 90 |

    Records: 3
    Generated on 2026-12-28

    Saved: output/lab_scores.csv
    Saved: output/lab_scores.md
    Error: Cannot instantiate abstract class ReportExporter

### Why export() is final and the format methods are abstract

`export()` is `final` because every report must follow the same steps: header, rows, then footer. No child class can change that order. `formatHeader()` and `formatRow()` are `abstract` because each format looks different, so each child class must write its own.

### Interface, abstract class and trait

- The interface `Exportable` says what an exporter must be able to do.
- The abstract class `ReportExporter` holds the shared data and steps, and leaves the formatting to its children.
- The trait `Timestampable` is a small reusable method that any class can use.

## AI tool statement
During this assignment, I used Claude as a learning aid to break down the concepts behind the problem. After writing the code on my own, I used it to check my work and point out errors or improvements. I made the final edits, tested the program, and understand the submitted code.