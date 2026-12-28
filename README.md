# DCIT 201 Assignment 2 - Object-Oriented Programming Principles in PHP

- **Full Name:** Afrane Osborn
- **Student ID:** 22483938
- **Public Repository:** https://github.com/osbornafrane04-png/dcit201-assignment2-php-22483938

## How to Run

php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php

## Outputs

### Q1: Encapsulation
Run `php q1-encapsulation/index.php` and paste the output here.

### Q2: Inheritance
Run `php q2-inheritance/index.php` and paste the output here.

### Q3: Polymorphism
Run `php q3-polymorphism/index.php` and paste the output here.

### Q4: Abstraction
Run `php q4-abstraction/index.php` and paste the output here.

## Answers to "In your README"

- **Q1:** `private` restricts visibility to the declaring class; `readonly` prevents reassignment after initialization. `$studentId` is `public readonly` so it can be read safely without mutation; `$scores` is `private` so validation runs through `addScore()`.
- **Q2:** `SmartPhone` inherits access to `protected $name` but cannot access `private $sku`. Overriding `final public function getSku()` in `FoodItem` fails with a fatal error because `final` methods cannot be overridden.
- **Q3:** `checkout()` uses dynamic dispatch through `PaymentMethod` without type checks. Supporting a gift voucher only requires adding a `GiftVoucher` class implementing `PaymentMethod`.
- **Q4:** `export()` is `final` to lock the export workflow, while `formatHeader()` and `formatRow()` are `abstract` for format-specific output. `Exportable` sets the contract, `ReportExporter` holds shared state and template flow, and `Timestampable` provides reusable date stamping.

## AI Usage Statement
AI tools were used to explain PHP 8 OOP concepts, verify assignment requirements, and organize documentation; all code was reviewed and tested locally.
