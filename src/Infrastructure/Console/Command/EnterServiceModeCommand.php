<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class EnterServiceModeCommand implements ConsoleCommand
{
    private const SERVICE_PIN = '1234';

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Parse: SERVICE <pin>
        $parts = explode(' ', $input);

        if (count($parts) < 2) {
            return "Usage: SERVICE <pin>";
        }

        $pin = $parts[1];

        if ($pin !== self::SERVICE_PIN) {
            return "Error: Invalid PIN";
        }

        $machine->enterServiceMode();
        return "Service mode activated. Use STOCK and COINS commands.";
    }
}
