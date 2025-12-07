<?php

namespace VendingMachine\Domain\Port;

use VendingMachine\Domain\ValueObject\Coin;

interface CashRegister
{
    public function addCoin(Coin $coin, int $count = 1): void;
    public function getCount(Coin $coin): int;
    /** @return Coin[] */
    public function calculateChange(int $amountInCents): array;
    /** @param Coin[] $coins */
    public function dispenseChange(array $coins): void;
}
