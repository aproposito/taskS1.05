<?php
class Triangle extends Shape {

public function area() : float {
    return  ($this-> getHeight() * $this-> getWidth())/2;
}
}