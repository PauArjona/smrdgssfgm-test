<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class EnterServiceModeCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        $machine->enterServiceMode();

        return "Service mode activated. Use STOCK and COINS commands.";
    }
}
