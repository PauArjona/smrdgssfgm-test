<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;

class HelpCommand implements ConsoleCommand
{
    public function execute(string $input, VendingMachine $machine): ?string
    {
        if ($machine->isInServiceMode()) {
            return $this->getServiceModeHelp();
        }

        return $this->getNormalModeHelp();
    }

    private function getNormalModeHelp(): string
    {
        return "Available commands (Normal mode):\n" .
            "  INSERT <amount>   - Insert a coin (0.05, 0.10, 0.25, 1.00)\n" .
            "  GET <item_name>   - Buy an item (Water, Juice, Soda)\n" .
            "  RETURN-COIN       - Return inserted coins\n" .
            "  BALANCE           - Show current balance\n" .
            "  SERVICE <pin>     - Enter service mode (requires PIN)\n" .
            "  HELP              - Show this manual\n" .
            "  EXIT              - Exit the application";
    }

    private function getServiceModeHelp(): string
    {
        $output = "Available commands (Service mode):\n";
        $output .= "  STOCK <item> <n>  - Add stock to inventory\n";
        $output .= "  COINS <value> <n> - Add coins to cash register\n";
        $output .= "  EXIT-SERVICE      - Exit service mode\n";
        $output .= "  HELP              - Show this manual\n";
        $output .= "  EXIT              - Exit the application";

        return $output;
    }
}
