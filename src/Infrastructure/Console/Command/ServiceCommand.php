<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class ServiceCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        return "SERVICE-MODE-NOT-IMPLEMENTED-YET";
    }
}
