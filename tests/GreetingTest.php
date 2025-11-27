<?php
namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Greeting;

class GreetingTest extends TestCase {
    public function testSayHello() {
        $greeting = new Greeting();

        // Assert that the output matches expectations
        $this->assertEquals(
            "Hello, Testing!",
            $greeting->sayHello("Testing")
        );
    }
}
