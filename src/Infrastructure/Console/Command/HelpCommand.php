<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class HelpCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        $output = "Available commands:\n";
        $output .= "  INSERT <amount>   - Insert a coin (0.05, 0.10, 0.25, 1.00)\n";
        $output .= "  GET <item_name>   - Buy an item (Water, Juice, Soda)\n";
        $output .= "  RETURN-COIN       - Return inserted coins\n";
        $output .= "  HELP              - Show this manual\n";
        $output .= "  EXIT              - Exit the application";

        return $output;
    }
}
