# DCIT 201 Assignment 2 (PHP)

- **Name:** Elsie Awotwe
- **Student ID:** 22483177
- **Repository:** https://github.com/awotweelsie/dcit201-assignment2-php-22483177

## How to run each question

You need PHP 8.2 or later (tested on PHP 8.3). Run these from the top folder of the repository:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

**Output**

```text
Record created for Elsie Awotwe, ID 22483177
Invalid ID: The student ID must have exactly 8 digits.
Invalid name: The name must not be empty.

Adding scores
DCIT 201 | 78 | saved
DCIT 205 | 64.5 | saved
STAT 221 | 51 | saved
DCIT 207 | 101 | refused
DCIT 201 | 95 | refused
DCIT-209 | 70 | refused
Courses saved: 3
DCIT 205 score: 64.5

Average and grades
Average before any scores: 0
Average of 4 courses: 70.44
MATH 223 grade: A
DCIT 201 grade: B+
DCIT 205 grade: C
STAT 221 grade: D
DCIT 299 grade: N/A

Trying to break the rules
Scores are protected: Cannot access private property StudentRecord::$scores
ID is protected: Cannot modify readonly property StudentRecord::$studentId
```

**Answer**

`private` limits where a property can be used: only code inside the class can read or change it. `readonly` limits how often it can be set: once it has a value, nothing can change it, not even the class itself.

Other parts of a program need to see `$studentId`, for example to print it, so it is public. It must never change, so it is also readonly. `$scores` has to change each time a course is added, so readonly would not work. It is private so that every score must pass the checks in `addScore()`.

## Question 2: Inheritance

**Output**

```text
All products
- Gari 2kg (FD-101) - GHS 45.00, best before 2027-03-15
- Yoghurt 500ml (FD-102) - GHS 22.00, best before 2026-12-10
- Desk Fan (EL-201) - GHS 280.00, warranty: 18 months
- Nova S5 (PH-301) - GHS 3200.00, warranty: 12 months, storage: 256 GB

Expiry check for 2026-12-28
Gari expired? No
Yoghurt expired? Yes

Phone with 15% off
Nova S5 (PH-301) - GHS 2720.00, warranty: 12 months, storage: 256 GB

Inheritance check
Is the phone a Product? Yes
Class chain: SmartPhone > ElectronicItem > Product
```

**Answer**

`$name` is `protected`, which means `Product` and every class below it can use it, so `$this->name` works in `SmartPhone`. `$sku` is `private` to `Product`, so child classes cannot use it directly. A smartphone still has a SKU, but it reads it through the public method `getSku()`.

When I added a `getSku()` method to `FoodItem`, PHP stopped with this error:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Desktop\EA\dcit201-assignment2-php-22483177\q2-inheritance\FoodItem.php on line 21
```

`getSku()` is marked `final` in `Product`, so child classes inherit it but may not replace it. This guarantees that every product reports its real stock code.

## Question 3: Polymorphism

**Output**

```text
Mobile Money - Telecel (0201234567)
  Amount: GHS 200.00
  Fee:    GHS 2.00
  Total:  GHS 202.00

Card **** 4242
  Amount: GHS 200.00
  Fee:    GHS 5.00
  Total:  GHS 205.00

Cash
  Amount: GHS 200.00
  Fee:    GHS 0.00
  Total:  GHS 200.00

Bank transfer from Ecobank
  Amount: GHS 200.00
  Fee:    GHS 3.50
  Total:  GHS 203.50

All fees together: GHS 10.50

Invalid mobile money numbers
Rejected: 1234567890 is not a 10-digit number starting with 0.
Rejected: 02012 is not a 10-digit number starting with 0.
```

**Answer**

`checkout()` only knows that it receives a `PaymentMethod`. It always calls `getFee()` and `getName()`, and PHP runs the version that belongs to the object it was given. A card works out 2.5%, cash returns 0 and a bank transfer returns 3.50, so the results differ while the function stays the same.

For a gift voucher I would add one new class, `GiftVoucher`, that implements `PaymentMethod` and has its own `getName()` and `getFee()`. `checkout()`, the interface and the four existing payment classes would not change.

## Question 4: Abstraction

**Output**

```text
=== CsvExporter ===
Student ID,Name,Score
10000001,"Addo, Yaw",18
10000002,"Tetteh, Naa",15
10000003,"Sarpong, Kwame",20
Records: 3 - Generated on 2026-12-28
Saved to output/lab3-report.csv

=== MarkdownExporter ===
# Lab 3 Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Addo, Yaw | 18 |
| 10000002 | Tetteh, Naa | 15 |
| 10000003 | Sarpong, Kwame | 20 |

Records: 3 - Generated on 2026-12-28
Saved to output/lab3-report.md

Not allowed: Cannot instantiate abstract class ReportExporter
```

**Answer**

`export()` is final because the order of a report (header, rows, footer) must be the same for every format, so no child class may change it. `formatHeader()` and `formatRow()` are abstract because `ReportExporter` cannot know how each format should look. Each child class has to write its own.

- **Interface (`Exportable`):** says what an exporter must offer, with no code. `saveReport()` depends only on this, so it accepts any exporter.
- **Abstract class (`ReportExporter`):** holds the title, the date and the shared export steps, and leaves the formatting to its children.
- **Trait (`Timestampable`):** a reusable piece of code, `stamp()`, that any class can include whatever its parent is.

## AI statement

Yes, I used an AI tool: Claude, by Anthropic. Claude wrote the PHP classes and test programs, explained them, and drafted the answers in this README. I ran each program, checked its output against the requirements and made the commits.
