# dcit201-assignment2-php-22475837

**Name:** Adjei Degraft
**Student ID:** 22475837
**Repository:** https://github.com/Dhegrapht/dcit201-assignment2-php-22475837

## How to run each question

Requires PHP 8.1+ (built and tested on PHP 8.4.29).

- **Question 1 (Encapsulation):** `cd q1-encapsulation` then `php index.php`
- **Question 2 (Inheritance):** `cd q2-inheritance` then `php index.php`
- **Question 3 (Polymorphism):** `cd q3-polymorphism` then `php index.php`
- **Question 4 (Abstraction):** `cd q4-abstraction` then `php index.php`

## Output of each question

### Question 1
```
Student: Adjei Degraft (22475837)

bool(true)
bool(true)
bool(false)
bool(false)
bool(false)

Course count: 2
Average: 78.75

Grade for DCIT 201: A
Grade for DCIT 202: B
Grade for DCIT 999 (not added): N/A

Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Exp: 2026-01-10
Fresh Milk 1L (FD-002) - GHS 15.00 - Exp: 2027-06-01
Smart TV 43" (EL-001) - GHS 2500.00 - Warranty: 12 months
Galaxy A15 (EL-002) - GHS 1800.00 - Warranty: 12 months - Storage: 128GB

bool(true)
bool(false)

Galaxy A15 (EL-002) - GHS 1620.00 - Warranty: 12 months - Storage: 128GB

bool(true)
ElectronicItem
Product
```

### Question 3
```
Amount: GHS 200.00 | MTN Mobile Money (0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees across all methods: GHS 10.50

Caught: Phone number must be 10 digits starting with 0.
```

### Question 4
```
--- CSV ---
Name,Course,Score
Ama,DCIT 201,85
Kojo,DCIT 201,72
Efua,DCIT 201,90
Records: 3
Generated on 2026-12-27

--- Markdown ---
# Lab Scores

| Name | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 85 |
| Kojo | DCIT 201 | 72 |
| Efua | DCIT 201 | 90 |
Records: 3
Generated on 2026-12-27

output/scores.csv
output/scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

## In your README

### Question 1

`private` controls who can access a property — only code inside that same class can read or change it, not even from outside or from a subclass. `readonly` controls how many times a property can be set — once it's assigned (which must happen inside the constructor), it can never be changed again, even by code inside the class itself. The two are independent of each other.

`$studentId` is `public readonly` because other code needs to be able to read a student's ID (public), but once a record is created, the ID should never change (readonly) — a student's ID is permanent.

`$scores` is `private` instead, because it needs to stay mutable: `addScore()` adds new courses over time, so it can't be readonly. And it's kept private so that no outside code can bypass `addScore()`'s validation (the score range, duplicate, and format checks) by editing the array directly — any change to `$scores` has to go through the class's own rules.

### Question 2

`SmartPhone` can use `$this->name` because `name` is declared `protected` in `Product` — protected properties are hidden from outside code, but they're still inherited and directly accessible by any subclass in the chain (`FoodItem`, `ElectronicItem`, `SmartPhone`). `$this->sku`, by contrast, is declared `private`, which is stricter: it's locked to the exact class where it's declared and isn't visible to any subclass at all. The only way to get at the SKU from outside `Product` is through the public `getSku()` method.

Trying to override `getSku()` in `FoodItem` produced this error:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\DELL\testdir\dcit201-assignment2-php-22475837\q2-inheritance\FoodItem.php on line 28
```
This happens because `getSku()` is marked `final` in `Product`. `final` tells PHP that no subclass is ever allowed to redefine that method — it's enforced by the language itself. Since every product type should report its SKU identically, `Product` locks the method down so nothing further down the inheritance chain can change what it returns.

### Question 3

`checkout()` only knows about the `PaymentMethod` interface — it calls `$method->getName()` and `$method->getFee($amount)` without ever knowing which concrete class it's actually holding. PHP decides at runtime which class's actual methods to run, based on the real object passed in — that's what lets `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` each produce different output through the exact same line of code. No `if`, `switch`, or `instanceof` is needed because each object already knows how to answer those two questions in its own way.

To support a new payment type like a gift voucher, I would only need to add one new class, e.g. `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the `PaymentMethod` interface, or any existing payment classes.

### Question 4

`export()` is `final` because the overall sequence — build the header, add one line per row, then the footer — should be exactly the same for every exporter, no matter the format. Marking it final locks that structure in place. `formatHeader()` and `formatRow()` are `abstract` because what the header and each row look like differs per format (commas for CSV, a table row for Markdown) — so `ReportExporter` leaves those as empty slots each subclass must fill in.

The three pieces play different roles: the interface (`Exportable`) defines the contract — any `Exportable` object is guaranteed to have `export()` and `getFileExtension()`, which is what lets `saveReport()` accept any exporter without caring about its concrete type. The abstract class (`ReportExporter`) provides the shared skeleton and partial implementation — it can't be instantiated directly since it's incomplete without the formatting methods. The trait (`Timestampable`) is unrelated to the class hierarchy — it's a reusable chunk of behavior (`stamp()`) mixed directly into `ReportExporter`.

## AI tool use

I used Claude (Anthropic) as an AI assistant throughout this assignment. It explained the OOP concepts involved (constructor property promotion, `readonly`, `protected` vs `private`, `final` methods, interfaces, traits, abstract classes, backed enums), helped me write and structure the code for all four questions, helped me set up my development environment (installing PHP, configuring VS Code), helped debug git and terminal issues, and helped me understand the fatal error produced when overriding a `final` method. I ran and tested every question myself with `php index.php` and confirmed the output matched expectations before committing.
