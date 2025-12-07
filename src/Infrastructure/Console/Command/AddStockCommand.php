<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class AddStockCommand implements ConsoleCommand
{
    use QuantityValidator;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Parse: STOCK <item_name> <number>
        $parts = explode(' ', $input);

        if (count($parts) < 3) {
            return "Usage: STOCK <item_name> <number>";
        }

        $itemName = strtoupper($parts[1]);
        $quantity = $parts[2];

        $error = $this->validateQuantity($quantity);
        if ($error) {
            return $error;
        }

        $machine->addStock($itemName, (int) $quantity);

        return "Added {$quantity} units of {$itemName} to inventory";
    }
}
