<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class BalanceCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        $amount = $machine->getInsertedAmount();
        return "Current balance: " . number_format($amount, 2) . "€";
    }
}
