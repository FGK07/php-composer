<?php

require_once __DIR__ . '/vendor/autoload.php';

use Monolog\Logger;
use Monolog\Level;
use Monolog\Handler\StreamHandler;

$log = new Logger('Ferdian Egha Kuncoro');
$log->pushHandler(new StreamHandler('application.log',Level::Info));

$log->info('Hello World');
$log->info('Selamat Belajar Composer');