<?php
require_once "../src/Shape.php";
require_once "../src/Triangle.php";
require_once "../src/Rectangle.php";

$rectang1 = new Rectangle(10, 5);
$triang1 = new Triangle(10, 5);

$shapes = [$rectang1, $triang1];
foreach($shapes as $tempShape){
    echo "This triangle area is: ". $tempShape->area() . "<br>";
}

// echo "This triangle area is: ". $triang1->area() . "<br>";
// echo "This rectangle area is: ". $rectang1->area(); 