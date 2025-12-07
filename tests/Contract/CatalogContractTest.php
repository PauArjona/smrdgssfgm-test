<?php

namespace Tests\Contract;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\ValueObject\Item;

abstract class CatalogContractTest extends TestCase
{
    abstract protected function createCatalog(): Catalog;

    public function testAddItemAndFindItem(): void
    {
        $catalog = $this->createCatalog();
        $item = new Item('Water', 65);

        $catalog->addItem($item);

        $found = $catalog->findItem('Water');

        $this->assertNotNull($found);
        $this->assertEquals('Water', $found->name);
        $this->assertEquals(65, $found->priceInCents);
    }

    public function testFindItemReturnsNullWhenNotFound(): void
    {
        $catalog = $this->createCatalog();

        $found = $catalog->findItem('Unknown');

        $this->assertNull($found);
    }

    public function testAddMultipleItems(): void
    {
        $catalog = $this->createCatalog();

        $catalog->addItem(new Item('Water', 65));
        $catalog->addItem(new Item('Juice', 100));
        $catalog->addItem(new Item('Soda', 150));

        $this->assertNotNull($catalog->findItem('Water'));
        $this->assertNotNull($catalog->findItem('Juice'));
        $this->assertNotNull($catalog->findItem('Soda'));
    }
}
