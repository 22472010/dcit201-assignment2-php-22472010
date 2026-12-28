# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

- **Full Name:** Boahene Gad
- **Student ID:** 22472010
- **Repository Link:** https://github.com/<your-github-username>/dcit201-assignment2-php-22472010

*(Replace `<your-github-username>` with your actual GitHub username before pushing.)*

---

## How to Run Each Question

Run these commands from the root folder of the repository (requires PHP 8.1+):

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php

Question 1: Encapsulation (q1-encapsulation/index.php)
Student: Boahene Gad (ID: 22472010)

--- Adding Valid Scores ---
bool(true)
bool(true)
bool(true)

--- Testing Invalid Score Additions ---
Score above 100 (DCIT 205, 105): bool(false)
Duplicate course (DCIT 201, 90): bool(false)
Badly formatted course code (dcit201, 80): bool(false)

--- Summary & Grades ---
Course count: 3
Average: 74.17
DCIT 201 grade: A
DCIT 203 grade: B+
STAT 221 grade: C
MATH 223 grade (not added): N/A

--- Testing Exceptions & Protection ---
Empty name rejected: Name cannot be empty.
Direct $scores access blocked: Cannot access private property StudentRecord::$scores
Modifying $studentId blocked: Cannot modify readonly property StudentRecord::$studentId

Question 2: Inheritance (q2-inheritance/index.php)
--- Product Summaries ---
Milk 1L (FD-001) - GHS 25.00 | Expires: 2026-11-15
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
Binatone Blender (EL-010) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-101) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

--- Expiry Checks (Today: 2026-12-28) ---
Is Milk expired? Yes
Is Rice expired? No

--- Applying 10% Discount to SmartPhone ---
Samsung Galaxy A55 (SP-101) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

--- Inheritance Hierarchy Checks ---
SmartPhone instanceof Product: true
SmartPhone instanceof ElectronicItem: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Question 3: Polymorphism (q3-polymorphism/index.php)
--- Checkout Results (GHS 200.00 each) ---
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card Payment (**** 1234) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Testing Invalid Mobile Money Number ---
Invalid phone rejected: Mobile money phone number must be 10 digits starting with 0.

Question 4: Abstraction (q4-abstraction/index.php)
--- CSV Export ---
Student ID,Name,Score,Grade
22472010,Boahene Gad,84.5,A
22472011,Ama Mensah,76,B+
22472012,Kofi Boateng,62,C
Total records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Score | Grade |
| --- | --- | --- | --- |
| 22472010 | Boahene Gad | 84.5 | A |
| 22472011 | Ama Mensah | 76 | B+ |
| 22472012 | Kofi Boateng | 62 | C |

Total records: 3 | Generated on 2026-12-28

--- Saved Files ---
CSV saved to: C:\Users\lo1ga\OneDrive\Desktop\dcit201-assignment2-php-22472010\q4-abstraction/output/lab_scores.csv
Markdown saved to: C:\Users\lo1ga\OneDrive\Desktop\dcit201-assignment2-php-22472010\q4-abstraction/output/lab_scores.md

--- Testing Abstract Class Instantiation ---
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

Question 1: private vs readonly
private controls visibility: only methods inside the StudentRecord class can read or modify the property.

readonly controls mutability: once a property is initialized in the constructor, its value can never be changed again (not even from inside the class).

$studentId is public readonly because outside code needs to read a student's ID freely, while guaranteeing that the ID can never be altered after the record is created. $scores is private because outside code must not be able to bypass the validation rules in addScore() (course code format, 0–100 range, no duplicates).

Question 2: protected vs private, and overriding a final method
SmartPhone can access $this->name because $name is declared protected in Product, which makes it visible to Product and all its subclasses (ElectronicItem and SmartPhone). It cannot access $this->sku because $sku is declared private in Product, restricting direct access strictly to Product itself (subclasses must use getSku()).

Attempting to override getSku() inside FoodItem produces a fatal error:
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line ...
This happens because getSku() is marked final in Product, which explicitly prevents any subclass from changing its implementation.
Question 3: Polymorphism in checkout()
checkout(PaymentMethod $method, float $amount) accepts any object that implements the PaymentMethod interface. At runtime, PHP calls the getName() and getFee() methods belonging to the actual object passed in (dynamic dispatch). Because each class encapsulates its own name format and fee logic, checkout() produces different results without using if, switch, or instanceof.

To add a new payment type (such as a GiftVoucher):

What to add: A new class (e.g., GiftVoucher.php) that implements PaymentMethod with its own getName() and getFee(), plus instantiating it in index.php.

What NOT to change: PaymentMethod.php, checkout(), and all existing payment classes (MobileMoney, CardPayment, CashPayment, BankTransfer).

Question 4: final vs abstract, and Interface vs Abstract Class vs Trait
export() is final because the overall algorithm/workflow (build header from keys, format each row, append footer) must stay identical for every report exporter (the Template Method pattern). formatHeader() and formatRow() are abstract because each subclass must supply its own format-specific implementation (comma-separated for CSV, table syntax for Markdown).

Interface (Exportable): Defines a strict contract (export() and getFileExtension()) that any exportable class promises to fulfill, allowing saveReport() to work with any Exportable object.

Abstract Class (ReportExporter): Provides the shared base structure, state ($title, $date), common footer logic, and the fixed export() workflow while forcing subclasses to implement the abstract formatting methods.

Trait (Timestampable): Provides a reusable helper method (stamp()) that can be mixed into ReportExporter (or other unrelated classes) without using up single inheritance.