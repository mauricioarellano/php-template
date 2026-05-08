<?php

declare(strict_types=1);

namespace App\Tests;

use App\Example;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function testGreet(): void
    {
        $example = new Example();
        $this->assertSame('Hello, World!', $example->greet('World'));
    }
}
