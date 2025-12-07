<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

trait CoinValidator
{
    protected function validateCoin(?Coin $coin): ?string
    {
        if ($coin === null) {
            $validValues = implode(', ', CoinType::getAsStringValues());
            return "Invalid coin value. Valid values: {$validValues}";
        }

        return null; // Valid coin
    }
}
