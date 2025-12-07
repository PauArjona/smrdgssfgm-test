<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class BuyItemCommand implements ConsoleCommand
{
    use CoinFormatter;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Input format: GET <item_name> (e.g. GET WATER) or GET-<item_name> (e.g. GET-SODA)
        $itemName = null;
        
        // Handle hyphen format (GET-SODA, GET-WATER, GET-JUICE)
        if (str_contains($input, 'GET-')) {
            $parts = explode('-', $input, 2);
            if (count($parts) === 2) {
                $itemName = ucfirst(strtolower($parts[1]));
            }
        } else {
            // Handle space format (GET WATER, GET SODA, GET JUICE)
            $parts = explode(' ', $input);
            if (count($parts) >= 2) {
                $itemName = ucfirst(strtolower($parts[1]));
            }
        }
        
        if (!$itemName) {
            return "Please specify an item name (e.g. GET WATER or GET-WATER)";
        }

        $result = $machine->buyItem($itemName);

        $output = strtoupper($result['item']->name);
        $change = $this->formatCoins($result['change']);

        if ($change) {
            $output .= ", " . $change;
        }

        return $output;
    }
}
