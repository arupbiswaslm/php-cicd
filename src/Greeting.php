<?php

namespace App;

class Greeting
{
    public function sayHello(string $name): string
    {
        return "Hello, " . $name . "!";
    }
}
