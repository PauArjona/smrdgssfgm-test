<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Dictionary\ItemName;
use VendingMachine\Domain\ValueObject\Item;

class ItemTest extends TestCase
{
    public function testItCanBeCreated(): void
    {
        $item = new Item(ItemName::WATER->value, 65);

        $this->assertEquals(ItemName::WATER->value, $item->name);
        $this->assertEquals(65, $item->priceInCents);
    }
}
