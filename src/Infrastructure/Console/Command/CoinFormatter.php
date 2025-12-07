<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\ValueObject\Coin;

trait CoinFormatter
{
    private function formatCoins(array $coins): string
    {
        if (empty($coins)) {
            return "";
        }

        $values = array_map(fn(Coin $c) => number_format($c->valueInFloat(), 2), $coins);
        return implode(', ', $values);
    }
}
