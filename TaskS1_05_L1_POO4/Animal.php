<?php
declare(strict_types=1);

abstract class Animal{
private string $name;

public function __construct(string $name) {
$this->name = $name;
if ($this->name == null){
        throw new Exception("It must be a name");
    }

}

public function getName():string {
return $this->name;
}

abstract public function getLanguage():string;

}