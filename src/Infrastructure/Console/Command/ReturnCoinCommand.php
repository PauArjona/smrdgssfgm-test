<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class ReturnCoinCommand implements ConsoleCommand
{
    use CoinFormatter;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        $coins = $machine->returnCoins();
        return $this->formatCoins($coins);
    }
}
