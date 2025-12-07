<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class InsertCoinCommand implements ConsoleCommand
{
    use CoinValidator;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Input format: INSERT <amount> (e.g. INSERT 0.25)
        $parts = explode(' ', $input);
        if (count($parts) < 2) {
            return "Please specify an amount (e.g. INSERT 0.25)";
        }

        $amount = $parts[1];
        $coin = Coin::fromFloat((float) $amount);

        $error = $this->validateCoin($coin);
        if ($error) {
            return $error;
        }

        $machine->insertCoin($coin);
        return "Current amount: " . number_format($machine->getInsertedAmount(), 2) . "€";
    }
}
