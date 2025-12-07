<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class InsertCoinCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Input format: INSERT <amount> (e.g. INSERT 0.25)
        $parts = explode(' ', $input);
        if (count($parts) < 2) {
            return "Please specify an amount (e.g. INSERT 0.25)";
        }

        $amount = $parts[1];

        try {
            $coin = Coin::fromFloat((float) $amount);

            if (!$coin) {
                throw new \InvalidArgumentException();
            }

            $machine->insertCoin($coin);
            return "Current amount: " . number_format($machine->getInsertedAmount(), 2) . "€";
        } catch (\InvalidArgumentException $e) {
            return "Invalid coin. Accepted: 0.05, 0.10, 0.25, 1.00";
        }
    }
}
