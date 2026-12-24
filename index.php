<?php

use Src\BankAccount;
use Src\Book;
use Src\DVD;
use Src\File;
use Src\Rectangle;
use Src\Square;
use Src\Triangle;
use Src\Validation;
use Src\Vehicle;

require_once "vendor/autoload.php";



$square = new Square(10);

echo "Original Side: " . $square->getSide() . "<br>";
echo "Original Area: " . $square->getArea() . "<br>";

$square->resize(5);

echo "New Side: " . $square->getSide() . "<br>";
echo "New Area: " . $square->getArea() . "<br>";



// ======================================================


$vehicle = new Vehicle("Toyota", "Corolla", 2024); // true
// $vehicle = new Vehicle("Toyota", "Corolla", 1850); // error

echo $vehicle->getDetails() . "<br>";


// ======================================================
$account = new BankAccount(7, 2000);

echo "Account Number: " . $account->getAccountNumber() . "<br>";

$account->deposit(500);
$account->withdraw(700);

echo "Current Balance: " . $account->getBalance();

// ======================================================

$book = new Book(1, "Clean Code", 2008, "Mohamed", 464);

$dvd = new DVD(2, "PHP OOP Course", 2024, 120, "Ali");

echo "<pre>";
echo $book->getInfo();
echo "<br>";
echo "<br>";
echo $dvd->getInfo();
echo "</pre>";


// ======================================================



$file1 = new File("image.png", 2.5);
$file2 = new File("video.mp4", 10.5);
$file3 = new File("document.pdf", 1.0);

$files = [$file1, $file2, $file3];

echo "Total Files Size: " . File::getTotalSize($files);
echo "<br>";

// ======================================================

$email = "mohamed@gmail.com";
$password = "12345678";
$name = "Mohamed";
$age = "18";

echo "Email: ";
var_dump(Validation::validateEmail($email));

echo "Password: ";
var_dump(Validation::validatePassword($password));

echo "Name: ";
var_dump(Validation::validateRequired($name));

echo "Age: ";
var_dump(Validation::validateNumber($age));

// ======================================================

$rectangle = new Rectangle(10, 5);
$triangle = new Triangle(10, 5);

echo "<pre>";

echo "Rectangle Information<br>";
echo "Width: " . $rectangle->getWidth() . "<br>";
echo "Height: " . $rectangle->getHeight() . "<br>";
echo "Area: " . $rectangle->calculateArea() . "<br>";

echo "<br>-------------------------<br>";

echo "Triangle Information<br>";
echo "Base: " . $triangle->getBase() . "<br>";
echo "Height: " . $triangle->getHeight() . "<br>";
echo "Area: " . $triangle->calculateArea() . "<br>";

echo "</pre>";