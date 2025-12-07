<?php

namespace VendingMachine\Infrastructure\Persistence;

use VendingMachine\Domain\Port\Inventory;

class InMemoryInventory implements Inventory
{
    /** @var array<string, int> */
    private array $stock = [];

    public function addStock(string $itemName, int $count): void
    {
        $key = strtoupper($itemName);
        if (!isset($this->stock[$key])) {
            $this->stock[$key] = 0;
        }
        $this->stock[$key] += $count;
    }

    public function hasStock(string $itemName): bool
    {
        $key = strtoupper($itemName);
        return isset($this->stock[$key]) && $this->stock[$key] > 0;
    }

    public function dispense(string $itemName): void
    {
        $key = strtoupper($itemName);
        if (!$this->hasStock($itemName)) {
            throw new \RuntimeException("Item $itemName is out of stock");
        }
        $this->stock[$key]--;
    }

    public function getStock(string $itemName): int
    {
        return $this->stock[strtoupper($itemName)] ?? 0;
    }
}
