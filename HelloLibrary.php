<?php

require_once __DIR__ . '/vendor/autoload.php';

use Kuncoro\Customer;

$customer = new Customer("Egha");

echo $customer->sayHelo() . PHP_EOL;
echo $customer->sayHelo("Budi") . PHP_EOL;