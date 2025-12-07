<?php

namespace VendingMachine\Domain\Port;

use VendingMachine\Domain\ValueObject\Item;

interface Catalog
{
    public function findItem(string $name): ?Item;
    public function addItem(Item $item): void;
}
