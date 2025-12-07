<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;

class InMemoryInventoryTest extends TestCase
{
    private InMemoryInventory $inventory;

    protected function setUp(): void
    {
        $this->inventory = new InMemoryInventory();
    }

    public function testItStartsEmpty(): void
    {
        $this->assertEquals(0, $this->inventory->getStock('Water'));
        $this->assertFalse($this->inventory->hasStock('Water'));
    }

    public function testItCanAddStock(): void
    {
        $this->inventory->addStock('Water', 5);

        $this->assertEquals(5, $this->inventory->getStock('Water'));
        $this->assertTrue($this->inventory->hasStock('Water'));
    }

    public function testItCanDispenseItem(): void
    {
        $this->inventory->addStock('Water', 2);

        $this->inventory->dispense('Water');

        $this->assertEquals(1, $this->inventory->getStock('Water'));
    }

    public function testItThrowsExceptionWhenDispensingOutOfStock(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Item Water is out of stock");

        $this->inventory->dispense('Water');
    }

    public function testItIsCaseInsensitive(): void
    {
        $this->inventory->addStock('water', 5);

        $this->assertEquals(5, $this->inventory->getStock('WATER'));
        $this->assertTrue($this->inventory->hasStock('WaTeR'));
    }
}
