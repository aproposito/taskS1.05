<?php
declare(strict_types=1);

class Circle extends Shape {

private float $radius;

public function __construct(float $radius){
    $this->radius = $radius;
    
    if($this->radius < 0){
        throw new InvalidArgumentException("Radius must be positive.");
    }

}


public function area() : float {
    return $this->radius * (M_PI * M_PI);
}

    }