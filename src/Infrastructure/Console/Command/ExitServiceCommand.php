<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class ExitServiceCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        $machine->exitServiceMode();

        return "Service mode deactivated. Machine is now in normal mode.";
    }
}
