<?php

namespace VendingMachine\Domain\Model;

use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\Item;

class VendingMachine
{
    private array $insertedCoins = [];

    public function __construct(
        private Catalog $catalog,
        private Inventory $inventory,
        private CashRegister $cashRegister
    ) {
    }

    public function insertCoin(Coin $coin): void
    {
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
        $coins = $this->insertedCoins;
        $this->insertedCoins = [];
        return $coins;
    }


    public function buyItem(string $itemName): array
    {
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
}
