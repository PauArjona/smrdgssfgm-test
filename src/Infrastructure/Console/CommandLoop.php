<?php

namespace VendingMachine\Infrastructure\Console;

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\AddCoinsCommand;
use VendingMachine\Infrastructure\Console\Command\AddStockCommand;
use VendingMachine\Infrastructure\Console\Command\BalanceCommand;
use VendingMachine\Infrastructure\Console\Command\BuyItemCommand;
use VendingMachine\Infrastructure\Console\Command\ConsoleCommand;
use VendingMachine\Infrastructure\Console\Command\EnterServiceModeCommand;
use VendingMachine\Infrastructure\Console\Command\ExitServiceCommand;
use VendingMachine\Infrastructure\Console\Command\HelpCommand;
use VendingMachine\Infrastructure\Console\Command\InsertCoinCommand;
use VendingMachine\Infrastructure\Console\Command\ReturnCoinCommand;
use VendingMachine\Infrastructure\Console\Dictionary\CommandName;

class CommandLoop
{
    /** @var ConsoleCommand[] */
    private array $commands = [];

    public function __construct(
        private VendingMachine $vendingMachine
    ) {
        $this->commands = [
                // NORMAL COMMANDS
            CommandName::INSERT->value => new InsertCoinCommand(),
            CommandName::GET->value => new BuyItemCommand(),
            CommandName::RETURN_COIN->value => new ReturnCoinCommand(),
            CommandName::BALANCE->value => new BalanceCommand(),
                // SERVICE COMMANDS
            CommandName::STOCK->value => new AddStockCommand(),
            CommandName::COINS->value => new AddCoinsCommand(),
                // CHANGE MODE COMMANDS
            CommandName::SERVICE->value => new EnterServiceModeCommand(),
            CommandName::EXIT_SERVICE->value => new ExitServiceCommand(),
                // HELP COMMAND
            CommandName::HELP->value => new HelpCommand(),
        ];
    }

    /**
     * @param resource|null $inputStream
     */
    public function run($inputStream = null): void
    {
        echo "==================================================\n";
        echo "          VENDING MACHINE APPLICATION             \n";
        echo "==================================================\n";
        echo "Type 'HELP' to see available commands.\n";
        echo "Type 'EXIT' to quit.\n\n";

        $handle = $inputStream ?? fopen("php://stdin", "r");

        while (true) {
            echo "> ";
            $line = fgets($handle);

            if ($line === false) {
                break;
            }

            $line = trim($line);

            if (empty($line)) {
                continue;
            }

            if (strtoupper($line) === 'EXIT') {
                break;
            }

            try {
                $response = $this->handleCommand($line);
                if ($response) {
                    echo "-> " . $response . "\n";
                }
            } catch (\Throwable $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
        }

        if ($inputStream === null) {
            fclose($handle);
        }
    }

    private function handleCommand(string $input): ?string
    {
        $input = strtoupper($input);
        $commandName = $this->parseCommandName($input);

        $command = $this->resolveCommand($commandName);

        if (!$command) {
            return "Unknown command";
        }

        return $command->execute($input, $this->vendingMachine);
    }

    private function parseCommandName(string $input): string
    {
        // Handle hyphen format (e.g., "GET-SODA") as specified in examples
        if (str_starts_with($input, 'GET-')) {
            return 'GET';
        }
        
        $parts = explode(' ', $input);
        return $parts[0] ?? '';
    }

    private function resolveCommand(string $commandName): ?ConsoleCommand
    {
        // Try to match against CommandName enum
        $enumCase = CommandName::tryFrom($commandName);

        return match ($enumCase) {
                // NORMAL COMMANDS
            CommandName::INSERT => $this->commands[CommandName::INSERT->value],
            CommandName::GET => $this->commands[CommandName::GET->value],
            CommandName::RETURN_COIN => $this->commands[CommandName::RETURN_COIN->value],
            CommandName::BALANCE => $this->commands[CommandName::BALANCE->value],
                // SERVICE COMMANDS
            CommandName::STOCK => $this->commands[CommandName::STOCK->value],
            CommandName::COINS => $this->commands[CommandName::COINS->value],
                // CHANGE MODE COMMANDS
            CommandName::SERVICE => $this->commands[CommandName::SERVICE->value],
            CommandName::EXIT_SERVICE => $this->commands[CommandName::EXIT_SERVICE->value],
                // HELP COMMAND
            CommandName::HELP => $this->commands[CommandName::HELP->value],
            default => null,
        };
    }
}
