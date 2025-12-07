<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Domain\ValueObject\Item;
use VendingMachine\Infrastructure\Seeder\DefaultInventorySeeder;

class DefaultInventorySeederTest extends TestCase
{
    public function testItSeedsInventory(): void
    {
        $catalog = $this->createMock(Catalog::class);
        $inventory = $this->createMock(Inventory::class);

        // Expect 3 items to be added to catalog and inventory
        $catalog->expects($this->exactly(3))
            ->method('addItem')
            ->with($this->isInstanceOf(Item::class));

        $inventory->expects($this->exactly(3))
            ->method('addStock')
            ->with($this->isType('string'), $this->equalTo(10));

        $seeder = new DefaultInventorySeeder();
        $seeder->seed($catalog, $inventory);
    }
}
