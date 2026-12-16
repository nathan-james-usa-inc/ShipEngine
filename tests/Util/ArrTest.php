<?php

namespace AlwaysOpen\ShipEngine\Tests\Util;

use AlwaysOpen\ShipEngine\Util\Arr;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @covers \AlwaysOpen\ShipEngine\Util\Arr::flatten
 * @covers \AlwaysOpen\ShipEngine\Util\Arr::subArray
 */
#[CoversClass(Arr::class)]
final class ArrTest extends TestCase
{
    public function testFlatten(): void
    {
        $old = [
            [1],
            [2],
            [3],
        ];

        $new = Arr::flatten($old);

        $this->assertSame([1, 2, 3], $new);
    }
    
    public function testSubArray(): void
    {
        $old = [
            'one' => 1,
            'two' => 2,
            'three' => 3,
        ];

        $new = Arr::subArray($old, 'one', 'two');
        
        $this->assertArrayHasKey('one', $new);
        $this->assertArrayHasKey('two', $new);
        $this->assertArrayNotHasKey('three', $new);
    }
}
