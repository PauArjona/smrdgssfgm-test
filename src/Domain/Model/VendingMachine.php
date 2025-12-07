<?php

namespace VendingMachine\Domain\Model;

use VendingMachine\Domain\Dictionary\OperationalMode;
use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\Item;

class VendingMachine
{
    private array $insertedCoins = [];
    private OperationalMode $mode = OperationalMode::NORMAL;

    public function __construct(
        private Catalog $catalog,
        private Inventory $inventory,
        private CashRegister $cashRegister
    ) {
    }

    public function insertCoin(Coin $coin): void
    {
        if ($this->isInServiceMode()) {
            throw new \RuntimeException("Cannot insert coins in Service mode");
        }

        $this->insertedCoins[] = $coin;
    }

    public function getInsertedAmount(): float
    {
        $amount = 0;
        foreach ($this->insertedCoins as $coin) {
            $amount += $coin->valueInCents();
        }
        return $amount / 100;
    }

    /**
     * @return Coin[]
     */
    public function returnCoins(): array
    {
        if ($this->isInServiceMode()) {
            throw new \RuntimeException("Cannot return coins in Service mode");
        }

        $coins = $this->insertedCoins;
        $this->insertedCoins = [];
        return $coins;
    }


    public function buyItem(string $itemName): array
    {
        if ($this->isInServiceMode()) {
            throw new \RuntimeException("Cannot buy items in Service mode");
        }

        $item = $this->catalog->findItem($itemName);

        if (!$item) {
            throw new \RuntimeException("Item not found");
        }

        if (!$this->inventory->hasStock($itemName)) {
            throw new \RuntimeException("Item out of stock");
        }

        $amountInCents = (int) round($this->getInsertedAmount() * 100);

        if ($amountInCents < $item->priceInCents) {
            throw new \RuntimeException("Insufficient funds");
        }

        // Transaction Strategy: Optimistic + Rollback
        // 1. Add inserted coins to register (Escrow -> Register)
        foreach ($this->insertedCoins as $coin) {
            $this->cashRegister->addCoin($coin);
        }

        try {
            // 2. Calculate change needed
            $changeNeeded = $amountInCents - $item->priceInCents;
            $change = $this->cashRegister->calculateChange($changeNeeded);

            // 3. Commit: Dispense change (removes from register) and Item
            $this->cashRegister->dispenseChange($change);
            $this->inventory->dispense($itemName);

            // Clear escrow as they are now consumed/converted
            $this->insertedCoins = [];

            return [
                'item' => $item,
                'change' => $change
            ];

        } catch (\RuntimeException $e) {
            // 4. Rollback: Remove the inserted coins we just added
            $this->cashRegister->dispenseChange($this->insertedCoins);

            throw $e;
        }
    }

    public function service(array $items, array $coins): void
    {
        foreach ($items as $itemData) {
            // $itemData = ['item' => Item, 'count' => int]
            $this->catalog->addItem($itemData['item']);
            $this->inventory->addStock($itemData['item']->name, $itemData['count']);
        }

        foreach ($coins as $coinData) {
            // $coinData = ['coin' => Coin, 'count' => int]
            $this->cashRegister->addCoin($coinData['coin'], $coinData['count']);
        }
    }

    public function enterServiceMode(): void
    {
        $this->mode = OperationalMode::SERVICE;
    }

    public function exitServiceMode(): void
    {
        $this->mode = OperationalMode::NORMAL;
    }

    public function isInServiceMode(): bool
    {
        return $this->mode === OperationalMode::SERVICE;
    }

    public function isInNormalMode(): bool
    {
        return $this->mode === OperationalMode::NORMAL;
    }

    public function addStock(string $itemName, int $quantity): void
    {
        if ($this->isInNormalMode()) {
            throw new \RuntimeException("Stock management only available in Service mode");
        }

        if ($quantity <= 0) {
            throw new \RuntimeException("Quantity must be positive");
        }

        $this->inventory->addStock($itemName, $quantity);
    }

    public function addCoins(Coin $coin, int $quantity): void
    {
        if ($this->isInNormalMode()) {
            throw new \RuntimeException("Coin management only available in Service mode");
        }

        if ($quantity <= 0) {
            throw new \RuntimeException("Quantity must be positive");
        }

        $this->cashRegister->addCoin($coin, $quantity);
    }
}
