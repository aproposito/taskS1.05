<?php
class Platypus extends Animal{
    public function __construct(string $name)
    {
        parent::__construct($name);
    }

    public function getLanguage():string{
        return "platypese";
    }
}