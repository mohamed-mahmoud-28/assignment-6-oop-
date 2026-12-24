# PHP OOP Assignment 6

A PHP Object-Oriented Programming assignment demonstrating core OOP concepts through seven practical tasks.

## Overview

This project was developed to practice and demonstrate Object-Oriented Programming principles in PHP, including:

- Encapsulation
- Inheritance
- Interfaces
- Abstract Classes
- Static Methods
- Constructors
- Type Declarations
- Exception Handling
- Composer Autoloading (PSR-4)

## Tasks

### 1. Resizable & Square

- Created a `Resizable` interface.
- Implemented the interface in the `Square` class.
- Added resizing functionality and area calculation.
- Validated square dimensions and resize factors.

### 2. Vehicle

- Created a `Vehicle` class.
- Used a constructor to initialize vehicle information.
- Added a method to return vehicle details.
- Validated the manufacturing year.

### 3. Bank Account

- Created a `BankAccount` class.
- Implemented deposit and withdrawal operations.
- Added balance management and validation.
- Handled invalid transactions using exceptions.

### 4. Library Management

- Created a parent `LibraryItem` class.
- Implemented `Book` and `DVD` subclasses.
- Applied inheritance and method overriding.
- Extended the information method in each subclass.

### 5. File Size Calculator

- Created a `File` class.
- Implemented a static method to calculate the total size of multiple files.
- Validated the supplied objects.

### 6. Validation Utility

- Created a `Validation` utility class.
- Implemented email, password, required-field, and numeric validation methods.
- Used static methods for reusable validation logic.

### 7. Shapes

- Created an abstract `Shape` class.
- Implemented `Triangle` and `Rectangle`.
- Calculated areas using the correct mathematical formulas.
- Validated shape dimensions.

## Technologies Used

- PHP
- Object-Oriented Programming (OOP)
- Composer
- PSR-4 Autoloading

## Project Structure

```text
Assignment-6/
│
├── src/
│   ├── Resizable.php
│   ├── Square.php
│   ├── Vehicle.php
│   ├── BankAccount.php
│   ├── LibraryItem.php
│   ├── Book.php
│   ├── DVD.php
│   ├── File.php
│   ├── Validation.php
│   ├── Shape.php
│   ├── Triangle.php
│   └── Rectangle.php
│
├── vendor/
├── composer.json
├── composer.lock
├── index.php
├── README.md
└── .gitignore
```

## Requirements

- PHP 8.0 or higher
- Composer

## Installation & Usage

1. Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
```

2. Navigate to the project directory:

```bash
cd Assignment-6
```

3. Install Composer dependencies:

```bash
composer install
```

4. Run the project:

```bash
php index.php
```

## Learning Objectives

The main goal of this assignment is to strengthen practical PHP OOP skills by building reusable classes, organizing code properly, and applying object-oriented concepts in real examples.

---

**Assignment:** PHP OOP – Assignment 6  
**Author:** Mohamed Mahmoud Ghobara
