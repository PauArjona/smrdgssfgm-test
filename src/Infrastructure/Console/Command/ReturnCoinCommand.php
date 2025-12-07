<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class ReturnCoinCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        $coins = $machine->returnCoins();
        return $this->formatCoins($coins);
    }

    private function formatCoins(array $coins): string
    {
        if (empty($coins)) {
            return "";
        }

        $values = array_map(fn(Coin $c) => number_format($c->valueInFloat(), 2), $coins);
        return implode(', ', $values);
    }
}
