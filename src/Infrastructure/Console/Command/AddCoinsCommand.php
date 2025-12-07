<?php

namespace VendingMachine\Infrastructure\Console\Command;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;

class AddCoinsCommand implements ConsoleCommand
{
    use CoinValidator;

    public function execute(string $input, VendingMachine $machine): ?string
    {
        // Parse: COINS <value> <number>
        $parts = explode(' ', $input);

        if (count($parts) < 3) {
            return "Usage: COINS <value> <number>";
        }

        $value = $parts[1];
        $quantity = $parts[2];

        if (!is_numeric($quantity) || (int) $quantity <= 0) {
            return "Invalid quantity. Must be a positive number.";
        }

        $coin = Coin::fromFloat((float) $value);

        $error = $this->validateCoin($coin);
        if ($error) {
            return $error;
        }

        $machine->addCoins($coin, (int) $quantity);

        return "Added {$quantity} coins of {$value}€ to cash register";
    }
}
