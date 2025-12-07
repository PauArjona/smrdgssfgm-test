<?php

namespace Tests\Contract;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Port\Inventory;

abstract class InventoryContractTest extends TestCase
{
    abstract protected function createInventory(): Inventory;

    public function testAddStockAndHasStock(): void
    {
        $inventory = $this->createInventory();
        $inventory->addStock('Water', 10);

        $this->assertTrue($inventory->hasStock('Water'));
        $this->assertEquals(10, $inventory->getStock('Water'));
    }

    public function testHasStockReturnsFalseForUnknownItem(): void
    {
        $inventory = $this->createInventory();

        $this->assertFalse($inventory->hasStock('Unknown'));
    }

    public function testDispenseReducesStock(): void
    {
        $inventory = $this->createInventory();
        $inventory->addStock('Water', 5);

        $inventory->dispense('Water');

        $this->assertEquals(4, $inventory->getStock('Water'));
        $this->assertTrue($inventory->hasStock('Water'));
    }

    public function testDispenseThrowsWhenOutOfStock(): void
    {
        $this->expectException(\RuntimeException::class);

        $inventory = $this->createInventory();
        $inventory->dispense('Water');
    }

    public function testGetStockReturnsZeroForUnknownItem(): void
    {
        $inventory = $this->createInventory();

        $this->assertEquals(0, $inventory->getStock('Unknown'));
    }
}
