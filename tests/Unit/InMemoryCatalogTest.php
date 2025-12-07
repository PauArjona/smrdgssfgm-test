<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\ValueObject\Item;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;

class InMemoryCatalogTest extends TestCase
{
    private InMemoryCatalog $catalog;

    protected function setUp(): void
    {
        $this->catalog = new InMemoryCatalog();
    }

    public function testItStartsEmpty(): void
    {
        $this->assertNull($this->catalog->findItem('Water'));
    }

    public function testItCanAddItem(): void
    {
        $item = new Item('Water', 65);
        $this->catalog->addItem($item);

        $found = $this->catalog->findItem('Water');

        $this->assertNotNull($found);
        $this->assertEquals('Water', $found->name);
        $this->assertEquals(65, $found->priceInCents);
    }

    public function testItIsCaseInsensitive(): void
    {
        $item = new Item('Water', 65);
        $this->catalog->addItem($item);

        $found = $this->catalog->findItem('WATER');

        $this->assertNotNull($found);
        $this->assertEquals('Water', $found->name);
    }
}
