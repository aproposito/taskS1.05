<?php

require_once("./Animal.php");
require_once("./Platypus.php");
require_once("./Dingo.php");
$platy1 = new Platypus("Perry");
$dingo1 = new Dingo("Dong");

echo $platy1->getName() . " speaks fluently " . $platy1->getLanguage(). ". <br>";
echo $dingo1->getName() . " speaks fluently " . $dingo1->getLanguage(). ". <br>";