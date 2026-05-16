<?php

require_once __DIR__ . '/vendor/autoload.php';

use Kuncoro\Data\People;

$people = new People("Egha");

echo $people->sayHello("Budi") . PHP_EOL;