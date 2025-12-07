<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

interface ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string;
}
