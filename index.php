<?php

require_once './vendor/autoload.php';

use App\Greeting;

$greeting = new Greeting();
echo $greeting->sayHello(name: "Arup");
