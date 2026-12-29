# DCIT 201 Assignment 2 - PHP OOP

Samuel Nartey Amewuga - 22446701

Repository: https://github.com/nartylee/dcit201-assignment2-php-22446701

## How to run
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
cd q4-abstraction
php index.php
cd ..

## Q1 Encapsulation
Output:
bool(true)
bool(true)
bool(true)
Above 100: bool(false)
Duplicate: bool(false)
Bad code: bool(false)
Courses: 3
Average: 68.33
DCIT 201 grade: A
DCIT 203 grade: B
MATH 121 grade: E
Missing: N/A
Empty name rejected: Name cannot be empty
Private scores blocked: Cannot access private property StudentRecord::$scores
Readonly ID blocked: Cannot modify readonly property StudentRecord::$studentId

private controls who can access a property: only code inside the class. readonly controls writing: it can be set once when the object is created and never changed after. $studentId is public readonly so anyone can read the ID but nobody can change it. $scores is private so scores can only be added through addScore(), which validates the course code, range and duplicates.

## Q2 Inheritance
Output:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-01
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2027-06-01
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-002) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
Rice expired on 2026-12-28? bool(true)
Milk expired on 2026-12-28? bool(false)
Phone after 10% discount: Samsung Galaxy A15 (EL-002) - GHS 1620.00 | Warranty: 24 months | Storage: 128GB
Phone instanceof Product? bool(true)
Parent of SmartPhone: ElectronicItem

$name is protected, so subclasses inherit access to it. $sku is private to Product, so SmartPhone cannot use $this->sku directly and must use getSku(). Trying to override getSku() in FoodItem gives: Fatal error: Cannot override final method Product::getSku(). This happens because getSku() is declared final in Product, meaning subclasses cannot replace it.

## Q3 Polymorphism
Output:
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Stanbic Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid number rejected: Phone must be 10 digits starting with 0

checkout() calls getName() and getFee() on whatever object it receives. Each class implements those methods differently, so the same checkout() code produces different fees and names. To add a gift voucher, I would create a new class implementing PaymentMethod with its own getName() and getFee(). I would not need to change checkout() at all.

## Q4 Abstraction
Output:
studentId,name,score
22446701,Samuel,85
22446702,Ama,78
22446703,Kwame,64
Total records: 3
Generated on 2026-12-28

# Lab Scores
| studentId | name | score |
| --- | --- | --- |
| 22446701 | Samuel | 85 |
| 22446702 | Ama | 78 |
| 22446703 | Kwame | 64 |
Total records: 3
Generated on 2026-12-28
Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Abstract blocked: Cannot instantiate abstract class ReportExporter

export() is final because the overall steps (header, rows, footer) must stay the same for every exporter. formatHeader() and formatRow() are abstract because each format writes them differently, so subclasses must provide them. The interface Exportable defines what an exporter must do. The abstract class ReportExporter provides the shared export process. The trait Timestampable provides reusable stamp() code that can be used in a class without inheritance.

## AI statement
I used an AI tool to explain OOP concepts and error messages, and to help check my code structure.

