<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class BuyItemCommand implements ConsoleCommand
{
    use CoinFormatter;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Input format: GET <item_name> (e.g. GET WATER)
        $parts = explode(' ', $input);
        if (count($parts) < 2) {
            return "Please specify an item name (e.g. GET WATER)";
        }

        $itemName = ucfirst(strtolower($parts[1]));

        $result = $machine->buyItem($itemName);

        $output = strtoupper($result['item']->name);
        $change = $this->formatCoins($result['change']);

        if ($change) {
            $output .= ", " . $change;
        }

        return $output;
    }
}
