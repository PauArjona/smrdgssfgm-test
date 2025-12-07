<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\CommandLoop;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;
use VendingMachine\Infrastructure\Seeder\DefaultCashRegisterSeeder;
use VendingMachine\Infrastructure\Seeder\DefaultInventorySeeder;

class CommandLoopIntegrationTest extends TestCase
{
    public function testCompleteUserFlowBuyItemWithChange(): void
    {
        // Setup real dependencies
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $cashRegisterSeeder = new DefaultCashRegisterSeeder();
        $cashRegisterSeeder->seed($cashRegister);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Insert 1€, buy Water (0.65€), expect 0.35€ change
        $input = "INSERT 1\nGET WATER\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Current amount: 1.00€", $output);
        $this->assertStringContainsString("WATER", $output);
        $this->assertStringContainsString("0.25", $output); // Change coins
        $this->assertStringContainsString("0.10", $output);
    }

    public function testCompleteUserFlowReturnCoins(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Insert coins and return them
        $input = "INSERT 0.25\nINSERT 0.10\nRETURN-COIN\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("0.25", $output);
        $this->assertStringContainsString("0.10", $output);
    }

    public function testCompleteUserFlowInsufficientFunds(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Try to buy without enough money
        $input = "INSERT 0.25\nGET SODA\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Error:", $output);
        $this->assertStringContainsString("Insufficient funds", $output);
    }

    public function testHelpCommand(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        $input = "HELP\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Available commands:", $output);
        $this->assertStringContainsString("INSERT", $output);
        $this->assertStringContainsString("GET", $output);
        $this->assertStringContainsString("RETURN-COIN", $output);
    }
}
