<?php
declare(strict_types=1);

class Platypus extends Animal{
    public function __construct(string $name)
    {
        parent::__construct($name);
    }

    public function getLanguage():string{
        return "platypese";
    }
}