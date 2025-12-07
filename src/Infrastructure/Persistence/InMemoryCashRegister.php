<?php

namespace VendingMachine\Infrastructure\Persistence;

use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

class InMemoryCashRegister implements CashRegister
{
    /** @var array<int, int> Map of Coin value (cents) => count */
    private array $coins = [];

    public function __construct()
    {
        foreach (CoinType::cases() as $coinType) {
            $this->coins[$coinType->value] = 0;
        }
    }

    public function addCoin(Coin $coin, int $count = 1): void
    {
        $this->coins[$coin->valueInCents()] += $count;
    }

    public function getCount(Coin $coin): int
    {
        return $this->coins[$coin->valueInCents()];
    }

    public function calculateChange(int $amountInCents): array
    {
        $change = [];
        $remaining = $amountInCents;

        $availableCoinTypes = CoinType::cases();
        usort($availableCoinTypes, fn(CoinType $a, CoinType $b) => $b->value <=> $a->value);

        $tempCoins = $this->coins;

        foreach ($availableCoinTypes as $coinType) {
            $coinValue = $coinType->value;
            while ($remaining >= $coinValue && $tempCoins[$coinValue] > 0) {
                $remaining -= $coinValue;
                $tempCoins[$coinValue]--;
                $change[] = new Coin($coinType);
            }
        }

        if ($remaining > 0) {
            throw new \RuntimeException("Cannot make exact change");
        }

        return $change;
    }

    public function dispenseChange(array $coins): void
    {
        foreach ($coins as $coin) {
            $this->coins[$coin->valueInCents()]--;
        }
    }
}
