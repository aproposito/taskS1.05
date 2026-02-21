<?php
declare(strict_types=1);

require_once __DIR__ . '/Animal.php';
require_once __DIR__ . '/Platypus.php';
require_once __DIR__ . '/Dingo.php';

$linebreak = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

$platy1 = new Platypus("Perry");
$dingo1 = new Dingo("Dong");

echo $platy1->getName() . " speaks fluently " . $platy1->getLanguage(). "." . $linebreak;
echo $dingo1->getName() . " speaks fluently " . $dingo1->getLanguage(). "." . $linebreak;