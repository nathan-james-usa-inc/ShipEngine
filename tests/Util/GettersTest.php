<?php

namespace AlwaysOpen\ShipEngine\Tests\Util;

use AlwaysOpen\ShipEngine\Util\Getters;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\TestCase;

/**
 * @covers \AlwaysOpen\ShipEngine\Util\Getters
 */
#[CoversTrait(Getters::class)]
final class GettersTest extends TestCase
{
    public function testFoundGetter(): void
    {
        $foo = new Foo();
        $this->assertEquals('baz', $foo->bar);
    }

    public function testUnfoundGetter(): void
    {
        $this->expectException(\RuntimeException::class);
        $foo = new Foo();
        $foo->baz;
    }
}
