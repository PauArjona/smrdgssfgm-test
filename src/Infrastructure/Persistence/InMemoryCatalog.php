<?php

namespace VendingMachine\Infrastructure\Persistence;

use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\ValueObject\Item;

class InMemoryCatalog implements Catalog
{
    /** @var array<string, Item> */
    private array $items = [];

    public function addItem(Item $item): void
    {
        $this->items[strtoupper($item->name)] = $item;
    }

    public function findItem(string $name): ?Item
    {
        return $this->items[strtoupper($name)] ?? null;
    }
}
