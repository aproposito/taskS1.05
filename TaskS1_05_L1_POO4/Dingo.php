<?php
class Dingo extends Animal{
    public function __construct(string $name){
         parent::__construct($name);
        }
    public function getLanguage(): string
    {
        return "dingese";
    }

}