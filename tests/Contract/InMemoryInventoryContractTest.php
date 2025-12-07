<?php

namespace Tests\Contract;

use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;

class InMemoryInventoryContractTest extends InventoryContractTest
{
    protected function createInventory(): Inventory
    {
        return new InMemoryInventory();
    }
}
