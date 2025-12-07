<?php

namespace VendingMachine\Domain\Port;

interface Inventory
{
    public function hasStock(string $itemName): bool;
    public function dispense(string $itemName): void;
    public function addStock(string $itemName, int $count): void;
    public function getStock(string $itemName): int;
}
