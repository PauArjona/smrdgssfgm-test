<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\ValueObject\Item;

class ItemTest extends TestCase
{
    public function testItCanBeCreated(): void
    {
        $item = new Item('Water', 65);

        $this->assertEquals('Water', $item->name);
        $this->assertEquals(65, $item->priceInCents);
    }
}
